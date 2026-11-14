<?php
// V3.0.0 M4 — AdminController: porting dari admin/*.php V2.6.6 (index, legacy)
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $recentUsers = DB::table('users as u')
            ->leftJoin('user_selected_professions as usp', function ($j) {
                $j->on('usp.user_id', '=', 'u.user_id')->where('usp.is_active', 1);
            })
            ->leftJoin('professions as p', 'p.profession_id', '=', 'usp.profession_id')
            ->where('u.role', 'user')
            ->groupBy('u.user_id', 'u.name', 'u.email', 'u.created_at')
            ->orderByDesc('u.created_at')->orderByDesc('u.user_id')
            ->limit(10)
            ->get(['u.user_id', 'u.name', 'u.email', 'p.title as active_profession']);

        return view('admin.dashboard', $this->withAdmin($request, 'dashboard', compact('counts', 'icons', 'recentUsers')));
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $query = DB::table('users as u')
            ->selectRaw("u.user_id,u.name,u.email,u.university,u.study_program,u.role,u.created_at,
                (SELECT p.title FROM user_selected_professions usp JOIN professions p ON p.profession_id=usp.profession_id
                 WHERE usp.user_id=u.user_id AND usp.is_active=1 ORDER BY usp.selected_at DESC,usp.selection_id DESC LIMIT 1) AS active_profession,
                (SELECT COUNT(*) FROM experiences ex WHERE ex.user_id=u.user_id) AS experience_count,
                (SELECT COUNT(*) FROM reflections rf WHERE rf.user_id=u.user_id) AS reflection_count");
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('u.name', 'like', "%$q%")->orWhere('u.email', 'like', "%$q%");
            });
        }
        $rows = $query->orderByDesc('u.created_at')->orderByDesc('u.user_id')->get();

        return view('admin.users', $this->withAdmin($request, 'users', compact('rows', 'q')));
    }

    public function legacy(Request $request)
    {
        return view('admin.legacy', $this->withAdmin($request, 'legacy'));
    }
}
