<?php
// V3.0.0 M2 — AssessmentController: porting 1:1 dari assessment.php + assessment_take.php +
// assessment_submit.php + assessment_result.php V2.6.6. Logika skoring identik.
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Services\AssessmentHelper;
use App\Services\AssessmentService;

class AssessmentController extends Controller
{
    public function choice(Request $request)
    {
        $uid = auth()->id();
        $pid = (int) ($request->input('profession_id', $request->input('profession_id', 0)));
        if (! $pid) {
            $a = $this->activeProfession($uid);
            $pid = (int) ($a->profession_id ?? 0);
        }
        $profession = $pid ? AssessmentHelper::profession($pid) : null;
        if (! $profession) {
            return redirect()->route('professions', ['catatan' => 'pilih-profesi']);
        }
        $competencies = AssessmentHelper::competencies($pid);
        $attemptA = AssessmentHelper::attempt($uid, $pid, 'A');
        $attemptB = AssessmentHelper::attempt($uid, $pid, 'B');
        $pendingA = 0;
        if ($attemptA && $attemptA['status'] === 'submitted') {
            $pendingA = DB::table('assessment_assignments')
                ->where('user_id', $uid)->where('attempt_id', $attemptA['attempt_id'])
                ->where('status', 'assigned')->count();
        }
        $selectedPackage = (! $attemptA || $attemptA['status'] === 'started') ? 'A' : 'B';
        $reviewLabel = AssessmentHelper::reviewModeLabel();

        return view('assessment', compact(
            'profession', 'competencies', 'attemptA', 'attemptB', 'pendingA', 'selectedPackage', 'pid',
            'reviewLabel'
        ))->with('pageTitle', 'Asesmen & Hasil | SkillPath')->with('breadcrumb', 'Asesmen & Hasil');
    }

    public function start(Request $request)
    {
        $uid = auth()->id();
        $pid = (int) $request->input('profession_id', 0);
        if (! $pid) {
            $a = $this->activeProfession($uid);
            $pid = (int) ($a->profession_id ?? 0);
        }
        $profession = $pid ? AssessmentHelper::profession($pid) : null;
        if (! $profession) {
            return redirect()->route('professions', ['catatan' => 'pilih-profesi']);
        }

        $package = (string) $request->input('package', '');
        if (! in_array($package, ['A', 'B'], true)) {
            return redirect('/assessment?profession_id='.$pid)->with('flash_danger', 'Jenis tes tidak dikenal.');
        }
        $attemptA = AssessmentHelper::attempt($uid, $pid, 'A');
        if ($package === 'B' && (! $attemptA || $attemptA['status'] !== 'submitted')) {
            return redirect('/assessment?profession_id='.$pid)->with('flash_warning', 'Selesaikan Asesmen Awal terlebih dahulu.');
        }
        $existing = AssessmentHelper::attempt($uid, $pid, $package);
        if ($existing) {
            return redirect(($existing['status'] === 'submitted' ? '/assessment-result?id=' : '/assessment-take?id=').(int)$existing['attempt_id']);
        }

        $reviewFilter = AssessmentHelper::pilotMode() ? '' : " AND q.review_status='approved'";
        $questions = DB::table('assessment_questions as q')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'q.competency_code')
            ->where('c.profession_id', $pid)->where('q.package', $package)
            ->orderBy('c.sort_order')->orderBy('q.question_code')
            ->get(['q.*']);

        $counts = [];
        foreach ($questions as $q) {
            $counts[$q->competency_code] = ($counts[$q->competency_code] ?? 0) + 1;
        }
        if (count($questions) !== 24 || count($counts) !== 3 || count(array_filter($counts, fn ($n) => $n === 8)) !== 3) {
            return redirect('/assessment?profession_id='.$pid)->with('flash_warning', 'Soal belum tersedia: perlu 24 soal terbagi 8/8/8 di tiga kompetensi.');
        }

        // V3.0.2 — randomize urutan soal per attempt (masukan dosen: soal sebaiknya diacak).
        // Kompisi 8/8/8 tetap terjaga karena shuffle dilakukan per grup kompetensi, bukan global.
        $grouped = $questions->groupBy('competency_code');
        $shuffled = $grouped->flatMap(fn ($group) => $group->shuffle())->values();
        // shuffle posisi awal: campur kompetensi agar tidak mengelompok (interleave proporsional)
        $interleaved = collect();
        $queues = $shuffled->groupBy('competency_code')->map(fn ($g) => $g->values());
        while ($queues->contains(fn ($q) => $q->isNotEmpty())) {
            foreach ($queues as $q) {
                if ($q->isNotEmpty()) $interleaved->push($q->shift());
            }
        }
        $questions = $interleaved;

        $attemptId = DB::table('assessment_attempts')->insertGetId([
            'user_id' => $uid, 'profession_id' => $pid, 'package' => $package,
            'status' => 'started', 'started_at' => now(),
        ]);

        $rows = [];
        $idx = 1;
        foreach ($questions as $q) {
            $rows[] = [
                'attempt_id' => $attemptId, 'question_code' => $q->question_code,
                'competency_code' => $q->competency_code, 'display_order' => $idx++,
                'stem_snapshot' => $q->stem, 'option_a_snapshot' => $q->option_a,
                'option_b_snapshot' => $q->option_b, 'option_c_snapshot' => $q->option_c,
                'option_d_snapshot' => $q->option_d, 'correct_option_snapshot' => $q->correct_option,
                'explanation_snapshot' => $q->explanation,
                'points_max' => $q->points,
            ];
        }
        DB::table('assessment_attempt_items')->insert($rows);

        return redirect('/assessment-take?id='.$attemptId);
    }

    public function take(Request $request)
    {
        $uid = auth()->id();
        $id = (int) $request->input('id', 0);
        $attempt = DB::table('assessment_attempts as a')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.attempt_id', $id)->where('a.user_id', $uid)
            ->first(['a.*', 'p.title as profession_title']);
        if (! $attempt) {
            return redirect()->route('learning')->with('flash_warning', 'Sesi ujian tidak ditemukan.');
        }
        if ($attempt->status === 'submitted') {
            return redirect('/assessment-result?id='.$id);
        }
        $items = DB::table('assessment_attempt_items as i')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'i.competency_code')
            ->where('i.attempt_id', $id)->orderBy('i.display_order')
            ->get(['i.*', 'c.title as competency_title']);
        $packageLabel = AssessmentHelper::packageLabel($attempt->package);
        $reviewLabel = AssessmentHelper::reviewModeLabel();

        return view('assessment_take', compact('attempt', 'items', 'packageLabel', 'reviewLabel'))
            ->with('pageTitle', 'Kerjakan Ujian | SkillPath')->with('breadcrumb', 'Kerjakan Asesmen');
    }

    public function submit(Request $request)
    {
        $uid = auth()->id();
        $id = (int) $request->input('attempt_id', 0);
        $answers = $request->input('answers', []);
        if (! is_array($answers) || count($answers) !== 24) {
            return redirect('/assessment-take?id='.$id)->with('flash_danger', 'Kamu harus menjawab seluruh 24 soal sebelum submit.');
        }

        $attempt = DB::table('assessment_attempts')->where('attempt_id', $id)->where('user_id', $uid)->first();
        if (! $attempt) {
            return redirect()->route('learning')->with('flash_danger', 'Akses sesi ujian tidak valid.');
        }
        if ($attempt->status !== 'started') {
            return redirect('/assessment-result?id='.$id);
        }

        $items = DB::table('assessment_attempt_items')->where('attempt_id', $id)->orderBy('display_order')->get();
        if (count($items) !== 24) {
            return redirect('/assessment-take?id='.$id)->with('flash_danger', 'Jumlah soal tidak sesuai.');
        }

        $stats = [];
        $totalEarned = 0; $totalMax = 0;
        foreach ($items as $item) {
            $code = $item->question_code;
            $chosen = $answers[$code] ?? null;
            if (! is_string($chosen) || ! in_array($chosen, ['A', 'B', 'C', 'D'], true)) {
                return redirect('/assessment-take?id='.$id)->with('flash_danger', 'Masih ada jawaban yang belum valid pada soal '.$code.'.');
            }
            $isCorrect = (int) ($chosen === $item->correct_option_snapshot);
            $awarded = $isCorrect ? (int) $item->points_max : 0;
            DB::table('assessment_attempt_items')->where('attempt_id', $id)->where('question_code', $code)
                ->update(['chosen_option' => $chosen, 'is_correct' => $isCorrect, 'points_awarded' => $awarded]);
            $stats[$item->competency_code] ??= ['earned' => 0, 'max' => 0];
            $stats[$item->competency_code]['earned'] += $awarded;
            $stats[$item->competency_code]['max'] += (int) $item->points_max;
            $totalEarned += $awarded; $totalMax += (int) $item->points_max;
        }
        if (count($stats) !== 3) {
            return redirect('/assessment-take?id='.$id)->with('flash_danger', 'Struktur kompetensi tidak lengkap.');
        }

        $finalScore = AssessmentService::finalScore(array_map(
            fn ($s) => ['earned' => $s['earned'], 'max' => $s['max']], $stats
        ));

        DB::table('assessment_attempts')->where('attempt_id', $id)->update([
            'status' => 'submitted', 'submitted_at' => now(),
            'earned_points' => $totalEarned, 'available_points' => $totalMax, 'score' => $finalScore,
        ]);

        // Assignment per kompetensi, prioritas skor terendah dulu (identik V2.6.6)
        asort($stats);
        $rank = 1;
        foreach ($stats as $code => $s) {
            $percent = $s['max'] > 0 ? 100 * $s['earned'] / $s['max'] : 0;
            $type = AssessmentService::recommendationType($percent);
            $lessons = DB::table('assessment_lessons')->where('competency_code', $code)->orderBy('sequence_no')->get();
            foreach ($lessons as $lesson) {
                if ($type !== 'dasar' && (int) $lesson->sequence_no === 1) continue;
                DB::table('assessment_assignments')->insertOrIgnore([
                    'user_id' => $uid, 'attempt_id' => $id, 'competency_code' => $code,
                    'lesson_code' => $lesson->lesson_code, 'recommendation_type' => $type,
                    'priority_rank' => $rank, 'source_score' => round($percent, 2),
                    'assigned_at' => now(), 'status' => 'assigned',
                ]);
            }
            $rank++;
        }

        return redirect('/assessment-result?id='.$id);
    }

    public function result(Request $request)
    {
        $uid = auth()->id();
        $id = (int) $request->input('id', 0);
        $attempt = DB::table('assessment_attempts as a')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.attempt_id', $id)->where('a.user_id', $uid)
            ->first(['a.*', 'p.title as profession_title']);
        if (! $attempt) {
            return redirect()->route('learning')->with('flash_warning', 'Hasil ujian tidak ditemukan.');
        }
        $scores = AssessmentHelper::scores($id);

        // V3.1 — AI rekomendasi via InferHub (fallback aman: null → teks statis)
        $aiAdvice = null;
        try {
            $aiAdvice = app(\App\Services\InferHubService::class)->studyAdvice(
                $attempt->profession_title,
                collect($scores)->mapWithKeys(fn ($s) => [$s['competency_code'] => [
                    'title' => $s['title'], 'percent' => (float) $s['percent'],
                ]])->all()
            );
        } catch (\Throwable $e) { report($e); }
        $assignments = DB::table('assessment_assignments')
            ->where('attempt_id', $id)->orderBy('priority_rank')
            ->get(['competency_code', 'lesson_code', 'recommendation_type', 'priority_rank', 'source_score', 'status']);

        $lessonTitles = [];
        foreach ($assignments as $a) {
            $lessonTitles[$a->lesson_code] = DB::table('assessment_lessons')->where('lesson_code', $a->lesson_code)->value('title');
        }

        return view('assessment_result', compact('attempt', 'scores', 'assignments', 'lessonTitles', 'aiAdvice'))
            ->with('pageTitle', 'Hasil Asesmen | SkillPath')->with('breadcrumb', 'Hasil Asesmen');
    }

    private function activeProfession($userId)
    {
        return DB::table('user_selected_professions as usp')
            ->join('professions as p', 'p.profession_id', '=', 'usp.profession_id')
            ->where('usp.user_id', $userId)->where('usp.is_active', 1)
            ->orderByDesc('usp.selected_at')->orderByDesc('usp.selection_id')
            ->first(['usp.profession_id', 'p.title', 'p.description']);
    }
}
