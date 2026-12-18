<?php
// V3.0.0 M4 — ResultsAdmin + AnalyticsAdmin + LessonEdit + QuestionEdit: porting dari V2.6.6
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentsExtraAdminController extends Controller
{
    public function results(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $package = (string) $request->input('package', '');
        if (! in_array($package, ['A', 'B'], true)) {
            $package = '';
        }

        $allowedSorts = [
            'submitted_at' => 'a.submitted_at',
            'score' => 'a.score',
            'user_name' => 'u.name',
            'profession_title' => 'p.title',
        ];
        $sort = (string) $request->input('sort', 'submitted_at');
        if (! isset($allowedSorts[$sort])) {
            $sort = 'submitted_at';
        }
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $perPage = (int) $request->input('per_page', 15);
        if (! in_array($perPage, [10, 15, 20, 50], true)) {
            $perPage = 15;
        }

        $query = DB::table('assessment_attempts as a')
            ->join('users as u', 'u.user_id', '=', 'a.user_id')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.status', 'submitted');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('u.name', 'like', "%$q%")
                    ->orWhere('u.email', 'like', "%$q%")
                    ->orWhere('p.title', 'like', "%$q%");
            });
        }
        if ($package !== '') {
            $query->where('a.package', $package);
        }

        $results = $query
            ->orderBy($allowedSorts[$sort], $dir)
            ->orderByDesc('a.attempt_id')
            ->paginate($perPage, ['a.attempt_id', 'a.package', 'a.score', 'a.submitted_at', 'p.title as profession_title', 'u.name as user_name', 'u.email as user_email'])
            ->withQueryString();

        $summary = DB::table('assessment_attempts as a')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.status', 'submitted')
            ->groupBy('p.profession_id', 'p.title', 'a.package')
            ->orderBy('p.title')->orderBy('a.package')
            ->get(['p.title as profession_title', 'a.package', DB::raw('COUNT(*) AS participants'), DB::raw('ROUND(AVG(a.score),1) AS average_score')]);

        return view('admin.results', [
            'adminSection' => 'results', 'adminUser' => auth()->user(),
            'results' => $results, 'summary' => $summary,
            'q' => $q, 'package' => $package, 'sort' => $sort, 'dir' => $dir, 'perPage' => $perPage,
        ]);
    }

    public function analytics(Request $request)
    {
        $assCompleted = (int) DB::table('assessment_attempts')->where('status', 'submitted')->count();
        $assUsers = (int) DB::table('assessment_attempts')->where('status', 'submitted')->distinct('user_id')->count('user_id');
        $assAssignment = (int) DB::table('assessment_assignments')->where('status', 'assigned')->count();
        $assAverage = (float) (DB::table('assessment_attempts')->where('status', 'submitted')->avg('score') ?? 0);

        $eventTotal = (int) DB::table('user_activity_events')->count();
        $viewTotal = (int) DB::table('user_activity_events')->where('event_name', 'profession_viewed')->count();
        $mapTotal = (int) DB::table('user_activity_events')->where('event_name', 'skill_map_opened')->count();

        $topProf = DB::table('user_activity_events as e')
            ->join('professions as p', 'p.profession_id', '=', 'e.entity_id')
            ->where('e.event_name', 'profession_viewed')->where('e.entity_type', 'profession')
            ->groupBy('p.profession_id', 'p.title')->orderByDesc('total')->orderBy('p.title')->limit(10)
            ->get(['p.title', DB::raw('COUNT(*) AS total')]);

        $topSkills = DB::table('user_activity_events as e')
            ->join('profession_skills as ps', 'ps.profession_id', '=', 'e.entity_id')
            ->join('skills as s', 's.skill_id', '=', 'ps.skill_id')
            ->where('e.event_name', 'skill_map_opened')->where('e.entity_type', 'profession')
            ->groupBy('s.skill_id', 's.name')->orderByDesc('total')->orderBy('s.name')->limit(10)
            ->get(['s.name', DB::raw('COUNT(*) AS total')]);

        $badgeRows = DB::table('achievements as a')
            ->leftJoin('user_achievements as ua', 'ua.achievement_id', '=', 'a.achievement_id')
            ->groupBy('a.achievement_id', 'a.title')->orderByDesc('total')->orderBy('a.title')
            ->get(['a.title', DB::raw('COUNT(ua.user_id) AS total')]);

        return view('admin.analytics', [
            'adminSection' => 'analytics', 'adminUser' => auth()->user(),
            'assCompleted' => $assCompleted, 'assUsers' => $assUsers, 'assAssignment' => $assAssignment,
            'assAverage' => $assAverage ?: 0, 'eventTotal' => $eventTotal, 'viewTotal' => $viewTotal,
            'mapTotal' => $mapTotal, 'topProf' => $topProf, 'topSkills' => $topSkills, 'badgeRows' => $badgeRows,
        ]);
    }

    public function lessonEdit(Request $request)
    {
        $id = (string) ($request->input('id') ?? $request->input('lesson_code', ''));
        $lesson = DB::table('assessment_lessons')->where('lesson_code', $id)->first();
        if (! $lesson) {
            return redirect()->route('admin.assessments')->with('flash_danger', 'Materi tidak ditemukan.');
        }

        if ($request->isMethod('post')) {
            $fields = ['title', 'content', 'worked_example', 'practice_prompt', 'practice_guidance'];
            $values = [];
            foreach ($fields as $field) {
                $val = trim((string) $request->input($field, ''));
                if ($val === '' || strlen($val) > 50000) {
                    return redirect()->route('admin.lesson_edit', ['id' => $id])
                        ->with('flash_danger', "Field $field wajib diisi dan dibatasi 50.000 byte.");
                }
                $values[$field] = $val;
            }
            DB::table('assessment_lessons')->where('lesson_code', $id)->update($values);
            return redirect()->route('admin.lesson_edit', ['id' => $id])->with('flash_success', 'Materi diperbarui.');
        }

        return view('admin.lesson_edit', [
            'adminSection' => 'assessment', 'adminUser' => auth()->user(),
            'lesson' => $lesson, 'id' => $id,
        ]);
    }

    public function questionEdit(Request $request)
    {
        $id = (string) ($request->input('id') ?? $request->input('question_code', ''));
        $q = DB::table('assessment_questions')->where('question_code', $id)->first();
        if (! $q) {
            return redirect()->route('admin.assessments')->with('flash_danger', 'Butir soal tidak ditemukan.');
        }

        if ($request->isMethod('post')) {
            $fields = ['stem', 'option_a', 'option_b', 'option_c', 'option_d', 'explanation', 'indicator'];
            $data = [];
            foreach ($fields as $f) {
                $val = trim((string) $request->input($f, ''));
                if ($val === '' || mb_strlen($val) > 5000) {
                    return redirect()->route('admin.question_edit', ['id' => $id])
                        ->with('flash_danger', "Kolom $f wajib diisi dan maksimal 5.000 karakter.");
                }
                $data[$f] = $val;
            }
            $correct = (string) $request->input('correct_option', '');
            $status = (string) $request->input('review_status', 'draft');
            if (! in_array($correct, ['A', 'B', 'C', 'D'], true) || ! in_array($status, ['draft', 'approved'], true)) {
                return redirect()->route('admin.question_edit', ['id' => $id])
                    ->with('flash_danger', 'Kunci atau status tidak valid.');
            }
            $data['correct_option'] = $correct;
            $data['review_status'] = $status;
            DB::table('assessment_questions')->where('question_code', $id)->update($data);
            return redirect()->route('admin.question_edit', ['id' => $id])
                ->with('flash_success', 'Perubahan butir tersimpan untuk percobaan ujian baru. Riwayat sebelumnya tidak berubah.');
        }

        return view('admin.question_edit', [
            'adminSection' => 'assessment', 'adminUser' => auth()->user(),
            'q' => $q, 'id' => $id,
        ]);
    }
}
