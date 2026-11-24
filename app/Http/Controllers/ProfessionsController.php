<?php
// V3.0.0 M1 — ProfessionsController: porting 1:1 dari professions.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfessionsController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        // select_profession (POST)
        if ($request->isMethod('post') && $request->input('action') === 'select_profession') {
            $professionId = (int) $request->input('profession_id');
            $exists = DB::table('professions as p')
                ->join('assessment_professions as ap', 'ap.profession_id', '=', 'p.profession_id')
                ->where('ap.is_active', 1)->where('p.profession_id', $professionId)->first();
            if (! $exists) {
                return redirect()->route('professions')->with('flash_danger', 'Profesi tidak ditemukan.');
            }
            DB::beginTransaction();
            try {
                DB::table('user_selected_professions')->where('user_id', $userId)->update(['is_active' => 0]);
                DB::table('user_selected_professions')->insert(['user_id' => $userId, 'profession_id' => $professionId, 'is_active' => 1]);
                DB::commit();
                $this->logEvent($userId, 'profession_selected', 'profession', $professionId);
                try {
                    $this->createNotification($userId, 'activity_success', 'Profesi aktif diperbarui', 'Pilihan profesi aktifmu berhasil diperbarui.', 'profession', $professionId);
                } catch (\Throwable $e) { /* notifikasi gagal tidak menggagalkan pilihan */ }

                // Badge otomatis (native: professions.php → gamification, TIGA_ARAH via sync)
                \App\Services\GamificationService::sync($userId);
            } catch (\Throwable $e) {
                DB::rollBack();
                throw $e;
            }
            return redirect('/assessment?profession_id='.$professionId)->with('flash_success', 'Profesi aktif sudah diperbarui.');
        }

        $q = trim($request->input('q', ''));
        $category = trim($request->input('category', ''));

        $query = DB::table('professions as p')
            ->join('assessment_professions as ap', function ($j) {
                $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
            })
            ->join('profession_categories as c', 'c.category_id', '=', 'p.category_id')
            ->leftJoin('bookmarked_professions as b', function ($j) use ($userId) {
                $j->on('b.profession_id', '=', 'p.profession_id')->where('b.user_id', $userId);
            })
            ->select('p.*', 'c.name as category_name',
                DB::raw('CASE WHEN b.user_id IS NULL THEN 0 ELSE 1 END as is_saved'))
            ->orderBy('p.title');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('p.title', 'like', "%{$q}%")->orWhere('p.description', 'like', "%{$q}%");
            });
        }
        if ($category !== '') {
            $query->where('c.name', $category);
        }
        $professions = $query->get();

        $categories = DB::table('profession_categories as c')
            ->join('professions as p', 'p.category_id', '=', 'c.category_id')
            ->join('assessment_professions as ap', function ($j) {
                $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
            })
            ->distinct()->orderBy('c.name')->pluck('c.name');

        // V3.0.2 — profesi aktif untuk penanda kartu (POV QA F-3: user perlu tahu
        // "Mulai Asesmen" pada kartu lain tidak mengubah profesi aktifnya)
        $activeProfessionId = (int) (DB::table('user_selected_professions')
            ->where('user_id', $userId)->where('is_active', 1)
            ->orderByDesc('selected_at')->value('profession_id') ?? 0);

        // detail profesi (?id=)
        $detail = null; $detailSkills = collect(); $detailCompetencies = collect();
        if ($request->filled('id')) {
            $detail = DB::table('professions as p')
                ->join('assessment_professions as ap', function ($j) {
                    $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
                })
                ->join('profession_categories as c', 'c.category_id', '=', 'p.category_id')
                ->where('p.profession_id', (int) $request->input('id'))
                ->first(['p.*', 'c.name as category_name']);
            if ($detail) {
                $this->logEvent($userId, 'profession_viewed', 'profession', (int) $detail->profession_id);
                $detailSkills = DB::table('skills as s')
                    ->join('profession_skills as ps', 'ps.skill_id', '=', 's.skill_id')
                    ->where('ps.profession_id', $detail->profession_id)
                    ->orderBy('s.name')->get(['s.*']);
                $detailCompetencies = DB::table('assessment_competencies')
                    ->where('profession_id', $detail->profession_id)
                    ->orderBy('sort_order')
                    ->get(['competency_code', 'title', 'objective']);
            }
        }

        return view('professions', compact(
            'q', 'category', 'professions', 'categories', 'detail', 'detailSkills', 'detailCompetencies', 'activeProfessionId'
        ))->with('pageTitle', 'SkillPath')->with('breadcrumb', 'Jelajahi Profesi');
    }

    // ===== helper dari includes/activity_events.php =====
    private function logEvent($userId, $eventType, $subjectType, $subjectId)
    {
        try {
            DB::table('user_activity_events')->insert([
                'user_id' => $userId, 'event_name' => $eventType,
                'entity_type' => $subjectType, 'entity_id' => $subjectId,
                'occurred_at' => now(),
            ]);
        } catch (\Throwable $e) { /* logging gagal tidak menggagalkan aksi */ }
    }

    private function createNotification($userId, $type, $title, $message, $entityType, $entityId)
    {
        DB::table('user_notifications')->insert([
            'user_id' => $userId, 'type' => $type, 'title' => $title,
            'message' => $message, 'entity_type' => $entityType, 'entity_id' => $entityId,
            'created_at' => now(),
        ]);
    }
}
