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
        $progress = []; $last = []; $lessonsByComp = [];
        if ($profession) {
            $compCodes = array_column($competencies, 'competency_code');
            $rows = $compCodes !== []
                ? DB::table('assessment_lessons as l')
                    ->leftJoin('assessment_lesson_progress as lp', function ($j) use ($uid) {
                        $j->on('lp.lesson_code', '=', 'l.lesson_code')->where('lp.user_id', $uid);
                    })
                    ->whereIn('l.competency_code', $compCodes)
                    ->orderBy('l.sequence_no')
                    ->get(['l.lesson_code', 'l.competency_code', 'l.title', 'l.sequence_no', 'lp.completed_at'])
                : collect();

            $groupedLessons = $rows->groupBy('competency_code');
            foreach ($compCodes as $code) {
                $lessonsByComp[$code] = $groupedLessons->get($code, collect());
            }
            foreach ($rows as $p) {
                $progress[$p->lesson_code] = ! empty($p->completed_at);
            }
            foreach (['A', 'B'] as $package) {
                $last[$package] = AssessmentHelper::attempt($uid, $pid, $package);
            }
        }
        return view('learning', compact('professions', 'pid', 'profession', 'competencies', 'lessonsByComp', 'progress', 'last'))
            ->with('pageTitle', 'Materi Belajar | SkillPath')->with('breadcrumb', 'Materi Belajar');
    }

    public function lesson(Request $request, string $id)
    {
        $uid = auth()->id();
        $lesson = DB::table('assessment_lessons as l')
            ->leftJoin('assessment_competencies as c', 'c.competency_code', '=', 'l.competency_code')
            ->leftJoin('professions as p', 'p.profession_id', '=', 'c.profession_id')
            ->where('l.lesson_code', $id)
            ->first(['l.*', 'c.title as competency_title', 'c.profession_id', 'p.title as profession_title']);
        if (! $lesson) {
            return redirect()->route('learning')->with('flash_danger', 'Materi tidak ditemukan.');
        }
        $guide = null;
        $sourceRecord = null;
        try {
            $guide = DB::table('assessment_lesson_guides')->where('lesson_code', $id)->first();
        } catch (\Throwable $e) { /* tabel panduan belum ada */ }
        try {
            $sourceRecord = DB::table('assessment_source_register')->where('competency_code', $lesson->competency_code)->first();
        } catch (\Throwable $e) { /* tabel sumber belum ada */ }
        $isDone = (bool) DB::table('assessment_lesson_progress')->where('user_id', $uid)->where('lesson_code', $id)->value('completed_at');

        return view('lesson', compact('lesson', 'guide', 'sourceRecord', 'isDone'))
            ->with('pageTitle', $lesson->title . ' | SkillPath')->with('breadcrumb', $lesson->title);
    }

    public function markLessonComplete(Request $request, string $id)
    {
        $request->validate(['action' => 'required|in:complete']);
        $uid = auth()->id();

        if (! DB::table('assessment_lessons')->where('lesson_code', $id)->exists()) {
            return redirect()->route('learning')->with('flash_danger', 'Materi tidak ditemukan.');
        }

        $hasAssignmentForUser = false;
        try {
            DB::table('assessment_lesson_progress')->updateOrInsert(
                ['user_id' => $uid, 'lesson_code' => $id],
                ['completed_at' => now()]
            );
            // Native parity (lesson.php): tandai tugas belajar yang ditugaskan menjadi selesai
            $updated = DB::table('assessment_assignments')
                ->where('user_id', $uid)->where('lesson_code', $id)->where('status', 'assigned')
                ->update(['status' => 'completed', 'completed_at' => now()]);
            $hasAssignmentForUser = $updated > 0 || DB::table('assessment_assignments')
                ->where('user_id', $uid)->where('lesson_code', $id)->exists();
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('lesson', ['id' => $id])->with('flash_danger', 'Progres belajar belum dapat disimpan. Silakan coba lagi.');
        }

        if ($hasAssignmentForUser) {
            return redirect()->route('assignments')->with('flash_success', 'Materi ditandai selesai. Lanjutkan materi berikutnya di Rencana Belajarmu.');
        }

        return redirect()->route('lesson', ['id' => $id])->with('flash_success', 'Materi ditandai selesai dipelajari.');
    }

    /**
     * Pathy AI tutor (JSON). Pertanyaan user + isi materi → AiTutorService.
     * Fail-silent: error mengembalikan pesan ramah agar UI tidak crash.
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

        $service = app(\App\Services\AiTutorService::class);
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
        $skillId = (int) $request->input('skill_id', 0);
        $activeSkill = $skillId > 0 ? DB::table('skills')->where('skill_id', $skillId)->first(['skill_id', 'name']) : null;

        $pid = (int) $request->input('profession_id', $active->profession_id ?? 0);
        if (! AssessmentHelper::profession($pid) && $professions) {
            $pid = (int) $professions[0]['profession_id'];
        }
        $profession = AssessmentHelper::profession($pid);
        $comp = $profession ? AssessmentHelper::competencies($pid) : [];
        $extra = $this->extraResources($pid, $activeSkill ? (int) $activeSkill->skill_id : 0);

        return view('resources', compact('professions', 'pid', 'profession', 'comp', 'extra', 'activeSkill'))
            ->with('pageTitle', 'Referensi Pembelajaran | SkillPath')->with('breadcrumb', 'Referensi Pembelajaran');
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

    /**
     * Rujukan tambahan yang dikelola administrator (reference_resources),
     * dikelompokkan menurut jenis dan dilengkapi keterampilan terkait
     * lewat resource_skills.
     */
    private function extraResources(int $pid, int $skillId = 0): array
    {
        if ($pid <= 0) {
            return [];
        }

        $query = DB::table('reference_resources as r')
            ->leftJoin('resource_skills as rs', 'rs.resource_id', '=', 'r.resource_id')
            ->leftJoin('skills as s', 's.skill_id', '=', 'rs.skill_id')
            ->where('r.profession_id', $pid);

        if ($skillId > 0) {
            $query->whereExists(function ($sub) use ($skillId) {
                $sub->select(DB::raw(1))
                    ->from('resource_skills as rs2')
                    ->whereColumn('rs2.resource_id', 'r.resource_id')
                    ->where('rs2.skill_id', $skillId);
            });
        }

        $rows = $query
            ->orderBy('r.type')->orderBy('r.title')
            ->get(['r.resource_id', 'r.title', 'r.type', 'r.description', 'r.url', 'r.source', 's.name as skill_name']);

        $grouped = [];
        foreach ($rows as $r) {
            $id = (int) $r->resource_id;
            if (! isset($grouped[$id])) {
                $grouped[$id] = [
                    'title' => $r->title,
                    'type' => $r->type ?: 'Rujukan',
                    'description' => $r->description,
                    'url' => $r->url,
                    'source' => $r->source,
                    'skills' => [],
                ];
            }
            if ($r->skill_name) {
                $grouped[$id]['skills'][] = $r->skill_name;
            }
        }

        return array_values($grouped);
    }
}
