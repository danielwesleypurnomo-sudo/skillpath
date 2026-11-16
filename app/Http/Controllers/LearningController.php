<?php
// V3.0.0 M1 — LearningController: porting 1:1 dari learning.php + resources.php + methodology.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\AssessmentHelper;

class LearningController extends Controller
{
    public function learning(Request $request)
    {
        $uid = auth()->id();
        $professions = AssessmentHelper::professions();
        $pid = (int) $request->input('profession_id', 0);
        if (! $pid) {
            $selected = $this->activeProfession($uid);
            $pid = (int) ($selected->profession_id ?? 0);
        }
        $profession = $pid ? AssessmentHelper::profession($pid) : null;
        if (! $profession && $professions) {
            $profession = $professions[0];
            $pid = (int) $profession['profession_id'];
        }
        $competencies = $profession ? AssessmentHelper::competencies($pid) : [];
        $progress = []; $last = [];
        if ($profession) {
            $rows = DB::table('assessment_lessons as l')
                ->join('assessment_competencies as c', 'c.competency_code', '=', 'l.competency_code')
                ->leftJoin('assessment_lesson_progress as lp', function ($j) use ($uid) {
                    $j->on('lp.lesson_code', '=', 'l.lesson_code')->where('lp.user_id', $uid);
                })
                ->where('c.profession_id', $pid)
                ->get(['l.lesson_code', 'lp.completed_at']);
            foreach ($rows as $p) {
                $progress[$p->lesson_code] = ! empty($p->completed_at);
            }
            foreach (['A', 'B'] as $package) {
                $last[$package] = AssessmentHelper::attempt($uid, $pid, $package);
            }
        }
        return view('learning', compact('professions', 'pid', 'profession', 'competencies', 'progress', 'last'))
            ->with('pageTitle', 'Materi Belajar | SkillPath')->with('breadcrumb', 'Materi Belajar');
    }

    public function lesson(Request $request, string $id)
    {
        $uid = auth()->id();
        $lesson = DB::table('assessment_lessons')->where('lesson_code', $id)->first();
        if (! $lesson) {
            return redirect()->route('learning')->with('flash_danger', 'Materi tidak ditemukan.');
        }
        $guide = null;
        try {
            $guide = DB::table('assessment_lesson_guides')->where('lesson_code', $id)->first();
        } catch (\Throwable $e) { /* tabel panduan belum ada */ }
        $isDone = (bool) DB::table('assessment_lesson_progress')->where('user_id', $uid)->where('lesson_code', $id)->value('completed_at');

        return view('lesson', compact('lesson', 'guide', 'isDone'))
            ->with('pageTitle', $lesson->title . ' | SkillPath')->with('breadcrumb', $lesson->title);
    }

    public function markLessonComplete(Request $request, string $id)
    {
        $request->validate(['action' => 'required|in:complete']);
        $uid = auth()->id();
        try {
            DB::table('assessment_lesson_progress')->updateOrInsert(
                ['user_id' => $uid, 'lesson_code' => $id],
                ['completed_at' => now()]
            );
            // Native parity (lesson.php): tandai tugas belajar yang ditugaskan menjadi selesai
            DB::table('assessment_assignments')
                ->where('user_id', $uid)->where('lesson_code', $id)->where('status', 'assigned')
                ->update(['status' => 'completed', 'completed_at' => now()]);
        } catch (\Throwable $e) { report($e); }

        return redirect()->route('assignments')->with('flash_success', 'Materi ditandai selesai. Lanjutkan materi berikutnya di Rencana Belajarmu.');
    }

    /**
     * V3.1 — Pathy AI tutor (JSON). Pertanyaan user + isi materi → InferHub.
     * Fail-silent: error → 200 {ok:false, message} agar UI menampilkan pesan ramah.
     */
    public function tutor(Request $request, string $id)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
        ]);

        $uid = auth()->id();
        $lesson = DB::table('assessment_lessons')->where('lesson_code', $id)->first();
        if (! $lesson) {
            return response()->json(['ok' => false, 'message' => 'Materi tidak ditemukan.'], 404);
        }

        $service = app(\App\Services\InferHubService::class);
        if (! $service->enabled()) {
            return response()->json(['ok' => false, 'message' => 'Pathy AI belum dikonfigurasi. Hubungi pengelola SkillPath.'], 503);
        }

        $answer = $service->lessonTutor($lesson->title, (string) $lesson->content, $validated['question']);

        if ($answer === null) {
            return response()->json(['ok' => false, 'message' => 'Pathy sedang tidak tersedia, coba beberapa saat lagi ya.'], 503);
        }

        return response()->json(['ok' => true, 'answer' => $answer]);
    }

    public function resources(Request $request)
    {
        $uid = auth()->id();
        $professions = AssessmentHelper::professions();
        $active = $this->activeProfession($uid);
        $pid = (int) $request->input('profession_id', $active->profession_id ?? 0);
        if (! AssessmentHelper::profession($pid) && $professions) {
            $pid = (int) $professions[0]['profession_id'];
        }
        $profession = AssessmentHelper::profession($pid);
        $comp = $profession ? AssessmentHelper::competencies($pid) : [];

        return view('resources', compact('professions', 'pid', 'profession', 'comp'))
            ->with('pageTitle', 'Referensi IBM SkillsBuild | SkillPath')->with('breadcrumb', 'Referensi Pembelajaran');
    }

    public function methodology()
    {
        $sourceRows = AssessmentHelper::sourceRows();
        $draftCount = AssessmentHelper::draftCount();
        $approvedCount = AssessmentHelper::approvedCount();

        return view('methodology', compact('sourceRows', 'draftCount', 'approvedCount'))
            ->with('pageTitle', 'Cara Penilaian dan Sumber | SkillPath')->with('breadcrumb', 'Metode & Sumber');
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
