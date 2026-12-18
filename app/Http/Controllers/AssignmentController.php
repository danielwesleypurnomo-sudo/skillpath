<?php
// AssignmentController: Rencana Belajar dengan filter status & profesi
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function assignments(Request $request)
    {
        $uid = auth()->id();
        $statusFilter = (string) $request->input('status', '');
        if (! in_array($statusFilter, ['assigned', 'completed'], true)) {
            $statusFilter = '';
        }
        $professionFilter = (int) $request->input('profession_id', 0);

        $baseQuery = DB::table('assessment_assignments as a')
            ->join('assessment_lessons as l', 'l.lesson_code', '=', 'a.lesson_code')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'a.competency_code')
            ->join('assessment_attempts as att', 'att.attempt_id', '=', 'a.attempt_id')
            ->join('professions as p', 'p.profession_id', '=', 'att.profession_id')
            ->where('a.user_id', $uid);

        $allCounts = (clone $baseQuery)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN a.status='assigned' THEN 1 ELSE 0 END) as assigned_cnt, SUM(CASE WHEN a.status='completed' THEN 1 ELSE 0 END) as completed_cnt")
            ->first();

        $availableProfessions = (clone $baseQuery)
            ->distinct()
            ->orderBy('p.title')
            ->get(['p.profession_id', 'p.title']);

        if ($statusFilter !== '') {
            $baseQuery->where('a.status', $statusFilter);
        }
        if ($professionFilter > 0) {
            $baseQuery->where('att.profession_id', $professionFilter);
        }

        $rows = $baseQuery
            ->orderByRaw("(a.status='assigned') DESC")
            ->orderByDesc('a.assigned_at')->orderBy('a.priority_rank')->orderByDesc('a.assignment_id')
            ->get([
                'a.*', 'l.title as lesson_title', 'c.title as competency_title',
                'p.title as profession_title', 'att.package',
            ]);

        return view('assignments', compact('rows', 'statusFilter', 'professionFilter', 'availableProfessions', 'allCounts'))
            ->with('pageTitle', 'Rencana Belajar | SkillPath')->with('breadcrumb', 'Rencana Belajar');
    }
}
