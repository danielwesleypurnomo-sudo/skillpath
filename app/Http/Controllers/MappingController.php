<?php
// MappingController: pemetaan keterampilan bebas N+1 dan tanpa query mentah di Blade
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MappingController extends Controller
{
    public function index()
    {
        $userId = (int) auth()->id();
        $user = auth()->user();
        $active = $this->activeProfession($userId);

        $lastMapAss = null;
        if ($active) {
            $eventSessionKey = 'sp_map_logged_' . (int) $active->profession_id;
            if (! session()->has($eventSessionKey)) {
                try {
                    DB::table('user_activity_events')->insert([
                        'user_id' => $userId, 'event_name' => 'skill_map_opened',
                        'entity_type' => 'profession', 'entity_id' => (int) $active->profession_id,
                        'occurred_at' => now(),
                    ]);
                    session()->put($eventSessionKey, true);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
            \App\Services\GamificationService::award($userId, 'PENEROKA');

            $lastMapAss = DB::table('assessment_attempts')
                ->where('user_id', $userId)
                ->where('profession_id', (int) $active->profession_id)
                ->where('status', 'submitted')
                ->orderByDesc('submitted_at')
                ->orderByDesc('attempt_id')
                ->first();
        }

        $rows = collect();
        $coverage = ['total' => 0, 'reflected' => 0];
        if ($active) {
            $pid = (int) $active->profession_id;
            $rows = DB::table('profession_skills as ps')
                ->join('skills as s', 's.skill_id', '=', 'ps.skill_id')
                ->where('ps.profession_id', $pid)
                ->select(
                    's.skill_id', 's.name', 's.description', 'ps.is_core',
                    DB::raw("COALESCE(ps.source_name, 'Kurasi internal SkillPath') as mapping_source"),
                    DB::raw("COALESCE(ps.mapping_method, 'Kurasi administrator') as mapping_method"),
                    'ps.source_url', 'ps.rationale'
                )
                ->selectRaw(
                    'CASE WHEN EXISTS(
                        SELECT 1 FROM experiences e
                        JOIN experience_activities ea ON ea.experience_id = e.experience_id
                        JOIN activity_skill_mapping asm ON asm.activity_id = ea.activity_id
                        WHERE e.user_id = ? AND asm.skill_id = s.skill_id
                    ) THEN 1 ELSE 0 END as reflected',
                    [$userId]
                )
                ->orderBy('s.name')
                ->get();

            // Ambil seluruh konteks pengalaman untuk semua skill tercermin dalam 1 kueri (anti N+1)
            $reflectedIds = $rows->where('reflected', 1)->pluck('skill_id')->map(fn ($v) => (int) $v)->all();
            $contextsBySkill = collect();
            if ($reflectedIds !== []) {
                $contextsBySkill = DB::table('experiences as e')
                    ->join('experience_activities as ea', 'ea.experience_id', '=', 'e.experience_id')
                    ->join('activities as a', 'a.activity_id', '=', 'ea.activity_id')
                    ->join('activity_skill_mapping as asm', 'asm.activity_id', '=', 'a.activity_id')
                    ->where('e.user_id', $userId)
                    ->whereIn('asm.skill_id', $reflectedIds)
                    ->distinct()
                    ->orderBy('e.title')->orderBy('a.name')
                    ->get(['asm.skill_id', 'e.title as experience_title', 'a.name as activity_name'])
                    ->groupBy('skill_id');
            }

            foreach ($rows as $r) {
                $r->contexts = ((int) $r->reflected === 1)
                    ? $contextsBySkill->get($r->skill_id, collect())
                    : collect();
            }

            $coverage = ['total' => $rows->count(), 'reflected' => $rows->where('reflected', 1)->count()];
        }

        return view('mapping', compact('user', 'active', 'rows', 'coverage', 'lastMapAss'))
            ->with('pageTitle', 'Riwayat Pemetaan Keterampilan | SkillPath')->with('breadcrumb', 'Hasil Pemetaan');
    }

    private function activeProfession(int $userId)
    {
        return DB::table('user_selected_professions as usp')
            ->join('professions as p', 'p.profession_id', '=', 'usp.profession_id')
            ->where('usp.user_id', $userId)->where('usp.is_active', 1)
            ->orderByDesc('usp.selected_at')->orderByDesc('usp.selection_id')
            ->first(['usp.profession_id', 'p.title', 'p.description']);
    }
}
