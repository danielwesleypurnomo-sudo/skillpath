<?php
// V3.0.0 M4 — AssessmentsAdmin: porting dari admin/assessments.php V2.6.6
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentsAdminController extends Controller
{
    public function index(Request $request)
    {
        $counts = [
            'Profesi' => (int) DB::table('assessment_professions')->where('is_active', 1)->count(),
            'Kompetensi' => (int) DB::table('assessment_competencies')->count(),
            'Materi' => (int) DB::table('assessment_lessons')->count(),
            'Bank Soal' => (int) DB::table('assessment_questions')->count(),
            'Ujian Selesai' => (int) DB::table('assessment_attempts')->where('status', 'submitted')->count(),
        ];

        $stats = DB::table('assessment_competencies as c')
            ->join('professions as p', 'p.profession_id', '=', 'c.profession_id')
            ->selectRaw("p.title, c.competency_code, c.title AS competency_title,
                (SELECT COUNT(*) FROM assessment_questions q WHERE q.competency_code=c.competency_code AND q.package='A') AS qa,
                (SELECT COUNT(*) FROM assessment_questions q WHERE q.competency_code=c.competency_code AND q.package='B') AS qb,
                (SELECT COUNT(*) FROM assessment_lessons l WHERE l.competency_code=c.competency_code) AS lessons")
            ->orderBy('c.profession_id')->orderBy('c.sort_order')->get();

        $q = trim((string) $request->input('q', ''));
        $package = (string) $request->input('package', '');
        if (! in_array($package, ['A', 'B'], true)) {
            $package = '';
        }
        $status = (string) $request->input('status', '');
        if (! in_array($status, ['draft', 'approved'], true)) {
            $status = '';
        }
        $perPage = (int) $request->input('per_page', 20);
        if (! in_array($perPage, [10, 20, 50], true)) {
            $perPage = 20;
        }

        $query = DB::table('assessment_questions as q2')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'q2.competency_code')
            ->selectRaw('q2.question_code, q2.package, q2.indicator, q2.points, q2.review_status, c.title AS competency_title, q2.stem');
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('q2.question_code', 'like', "%$q%")->orWhere('q2.stem', 'like', "%$q%");
            });
        }
        if ($package !== '') {
            $query->where('q2.package', $package);
        }
        if ($status !== '') {
            $query->where('q2.review_status', $status);
        }

        $questions = $query
            ->orderBy('q2.competency_code')->orderBy('q2.package')->orderBy('q2.question_code')
            ->paginate($perPage)
            ->withQueryString();

        $lessonsByComp = DB::table('assessment_lessons')
            ->orderBy('competency_code')->orderBy('sequence_no')
            ->get(['lesson_code', 'competency_code', 'sequence_no', 'title'])
            ->groupBy('competency_code');

        $reviewMode = \App\Services\AssessmentHelper::pilotMode()
            ? 'uji coba (draft dapat dikerjakan)'
            : 'approved (hanya butir approved)';

        return view('admin.assessments', [
            'adminSection' => 'assessment', 'adminUser' => auth()->user(),
            'counts' => $counts, 'stats' => $stats, 'questions' => $questions,
            'lessonsByComp' => $lessonsByComp,
            'q' => $q, 'package' => $package, 'status' => $status, 'perPage' => $perPage, 'reviewMode' => $reviewMode,
        ]);
    }
}
