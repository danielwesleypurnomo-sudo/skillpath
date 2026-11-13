<?php
// V3.0.0 M1 — AssignmentController: porting 1:1 dari assignments.php + plans.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Services\AssessmentHelper;

class AssignmentController extends Controller
{
    public function assignments()
    {
        $uid = auth()->id();
        $rows = DB::table('assessment_assignments as a')
            ->join('assessment_lessons as l', 'l.lesson_code', '=', 'a.lesson_code')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'a.competency_code')
            ->join('assessment_attempts as att', 'att.attempt_id', '=', 'a.attempt_id')
            ->join('professions as p', 'p.profession_id', '=', 'att.profession_id')
            ->where('a.user_id', $uid)
            ->orderByRaw("(a.status='assigned') DESC")
            ->orderByDesc('a.assigned_at')->orderBy('a.priority_rank')->orderByDesc('a.assignment_id')
            ->get([
                'a.*', 'l.title as lesson_title', 'c.title as competency_title',
                'p.title as profession_title', 'att.package',
            ]);

        return view('assignments', compact('rows'))
            ->with('pageTitle', 'Rencana Belajar | SkillPath')->with('breadcrumb', 'Rencana Belajar');
    }

    public function plans()
    {
        $uid = auth()->id();
        $rows = DB::table('development_plans as d')
            ->join('professions as p', 'p.profession_id', '=', 'd.profession_id')
            ->join('skills as s', 's.skill_id', '=', 'd.skill_id')
            ->where('d.user_id', $uid)
            ->orderByDesc('d.updated_at')
            ->get(['d.*', 'p.title as profession_title', 's.name as skill_name']);

        return view('plans', compact('rows'))
            ->with('pageTitle', 'Catatan Rencana Pribadi | SkillPath')->with('breadcrumb', 'Catatan Rencana');
    }
}
