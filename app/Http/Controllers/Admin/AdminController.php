<?php
// V3.0.0 M4 — AdminController: porting dari admin/*.php V2.6.6 (index, legacy)
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    private function withAdmin(Request $request, string $section, array $data = [])
    {
        $data['adminSection'] = $section;
        $data['adminUser'] = auth()->user();
        return $data;
    }

    public function dashboard(Request $request)
    {
        $counts = [
            'Profesi Aktif' => (int) DB::table('assessment_professions')->where('is_active', 1)->count(),
            'Kompetensi' => (int) DB::table('assessment_competencies')->count(),
            'Materi' => (int) DB::table('assessment_lessons')->count(),
            'Soal' => (int) DB::table('assessment_questions')->count(),
            'Ujian Selesai' => (int) DB::table('assessment_attempts')->where('status', 'submitted')->count(),
        ];
        $icons = ['Profesi Aktif' => 'briefcase', 'Kompetensi' => 'diagram-3', 'Materi' => 'book', 'Soal' => 'clipboard-check', 'Ujian Selesai' => 'bar-chart'];
        $links = [
            'Profesi Aktif' => route('admin.professions'),
            'Kompetensi' => route('admin.assessments') . '#cakupan-modul',
            'Materi' => route('admin.assessments') . '#cakupan-modul',
            'Soal' => route('admin.assessments') . '#bank-soal',
            'Ujian Selesai' => route('admin.results'),
        ];

        $recentUsers = DB::table('users as u')
            ->selectRaw("u.user_id,u.name,u.email,u.created_at,
                (SELECT p.title FROM user_selected_professions usp JOIN professions p ON p.profession_id=usp.profession_id
                 WHERE usp.user_id=u.user_id AND usp.is_active=1 ORDER BY usp.selected_at DESC,usp.selection_id DESC LIMIT 1) AS active_profession")
            ->where('u.role', 'user')
            ->orderByDesc('u.created_at')->orderByDesc('u.user_id')
            ->limit(10)
            ->get();

        return view('admin.dashboard', $this->withAdmin($request, 'dashboard', compact('counts', 'icons', 'links', 'recentUsers')));
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $role = (string) $request->input('role', '');
        if (! in_array($role, ['user', 'admin'], true)) {
            $role = '';
        }

        $allowedSorts = [
            'created_at' => 'u.created_at',
            'name' => 'u.name',
            'email' => 'u.email',
            'role' => 'u.role',
            'experience_count' => 'experience_count',
        ];
        $sort = (string) $request->input('sort', 'created_at');
        if (! isset($allowedSorts[$sort])) {
            $sort = 'created_at';
        }
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $perPage = (int) $request->input('per_page', 15);
        if (! in_array($perPage, [10, 15, 20, 50], true)) {
            $perPage = 15;
        }

        $query = DB::table('users as u')
            ->selectRaw("u.user_id,u.name,u.email,u.university,u.study_program,u.role,u.created_at,
                (SELECT p.title FROM user_selected_professions usp JOIN professions p ON p.profession_id=usp.profession_id
                 WHERE usp.user_id=u.user_id AND usp.is_active=1 ORDER BY usp.selected_at DESC,usp.selection_id DESC LIMIT 1) AS active_profession,
                (SELECT COUNT(*) FROM experiences ex WHERE ex.user_id=u.user_id) AS experience_count");
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('u.name', 'like', "%$q%")->orWhere('u.email', 'like', "%$q%");
            });
        }
        if ($role !== '') {
            $query->where('u.role', $role);
        }

        $rows = $query
            ->orderBy($allowedSorts[$sort], $dir)
            ->orderByDesc('u.user_id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.users', $this->withAdmin($request, 'users', compact('rows', 'q', 'role', 'sort', 'dir', 'perPage')));
    }
}
