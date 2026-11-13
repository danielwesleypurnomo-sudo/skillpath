<?php
// V3.0.0 M1 — LessonController: porting 1:1 dari lesson.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Services\AssessmentHelper;

class LessonController extends Controller
{
    public function show(Request $request, string $id)
    {
        $uid = auth()->id();
        $lesson = DB::table('assessment_lessons as l')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'l.competency_code')
            ->join('professions as p', 'p.profession_id', '=', 'c.profession_id')
            ->where('l.lesson_code', $id)
            ->first(['l.*', 'c.title as competency_title', 'c.profession_id', 'p.title as profession_title']);

        if (! $lesson) {
            return redirect()->route('learning')->with('flash_warning', 'Materi tidak ditemukan.');
        }

        if ($request->isMethod('post')) {
            $request->validate(['action' => 'required|in:complete']);
            try {
                DB::table('assessment_lesson_progress')->insertOrIgnore([
                    'user_id' => $uid, 'lesson_code' => $id, 'completed_at' => now(),
                ]);
                DB::table('assessment_assignments')
                    ->where('user_id', $uid)->where('lesson_code', $id)
                    ->where('status', 'assigned')
                    ->update(['status' => 'completed', 'completed_at' => now()]);
            } catch (\Throwable $e) { throw $e; }
            return redirect()->route('lesson', ['id' => rawurlencode($id)])
                ->with('flash_success', 'Materi ditandai selesai. Lanjutkan belajar atau lihat penugasan berikutnya.');
        }

        $isDone = (bool) DB::table('assessment_lesson_progress')
            ->where('user_id', $uid)->where('lesson_code', $id)->value('completed_at');

        $guide = null; $sourceRecord = null; $supplementUnavailable = false;
        try {
            $guide = DB::table('assessment_lesson_guides')->where('lesson_code', $id)->first();
            $sourceRecord = DB::table('assessment_source_register')
                ->where('competency_code', $lesson->competency_code)->first();
        } catch (\Throwable $e) {
            $supplementUnavailable = true;
        }

        return view('lesson', compact('lesson', 'isDone', 'guide', 'sourceRecord', 'supplementUnavailable'))
            ->with('pageTitle', 'Materi | SkillPath')->with('breadcrumb', 'Materi Belajar');
    }
}
