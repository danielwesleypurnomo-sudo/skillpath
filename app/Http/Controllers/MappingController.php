<?php
// V3.0.0 M1 — MappingController final: query 1:1 dari mapping.php V2.6.6 (reflected + contexts + coverage)
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MappingController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $user = DB::table('users')->where('user_id', $userId)->first();
        $active = $this->activeProfession($userId);

        if ($active) {
            DB::table('user_activity_events')->insert([
                'user_id' => $userId, 'event_name' => 'skill_map_opened',
                'entity_type' => 'profession', 'entity_id' => (int) $active->profession_id,
                'occurred_at' => now(),
            ]);
            // Badge otomatis (native: mapping.php sp_award PENEROKA)
            \App\Services\GamificationService::award($userId, 'PENEROKA');
        }

        $rows = collect(); $coverage = ['total' => 0, 'reflected' => 0];
        if ($active) {
            $pid = (int) $active->profession_id;
            $rows = DB::table('profession_skills as ps')
                ->join('skills as s', 's.skill_id', '=', 'ps.skill_id')
                ->leftJoin('profession_skill_sources as pss', function ($j) {
                    $j->on('pss.profession_id', '=', 'ps.profession_id')->on('pss.skill_id', '=', 'ps.skill_id');
                })
                ->where('ps.profession_id', $pid)
                ->select(
                    's.skill_id', 's.name', 's.description', 'ps.is_core',
                    DB::raw("COALESCE(pss.source_name, 'Kurasi internal SkillPath') as mapping_source"),
                    DB::raw("COALESCE(pss.mapping_method, 'Kurasi administrator') as mapping_method"),
                    'pss.source_url', 'pss.rationale',
                    DB::raw("CASE WHEN EXISTS(
                        SELECT 1 FROM experiences e
                        JOIN experience_activities ea ON ea.experience_id = e.experience_id
                        JOIN activity_skill_mapping asm ON asm.activity_id = ea.activity_id
                        WHERE e.user_id = {$userId} AND asm.skill_id = s.skill_id
                    ) THEN 1 ELSE 0 END as reflected")
                )
                ->orderBy('s.name')->get();

            foreach ($rows as $r) {
                if ((int) $r->reflected === 1) {
                    $r->contexts = DB::table('experiences as e')
                        ->join('experience_activities as ea', 'ea.experience_id', '=', 'e.experience_id')
                        ->join('activities as a', 'a.activity_id', '=', 'ea.activity_id')
                        ->join('activity_skill_mapping as asm', 'asm.activity_id', '=', 'a.activity_id')
                        ->where('e.user_id', $userId)->where('asm.skill_id', $r->skill_id)
                        ->distinct()
                        ->orderBy('e.title')->orderBy('a.name')
                        ->get(['e.title as experience_title', 'a.name as activity_name']);
                } else {
                    $r->contexts = collect();
                }
            }
            $coverage = ['total' => $rows->count(), 'reflected' => $rows->where('reflected', 1)->count()];
        }

        return view('mapping', compact('user', 'active', 'rows', 'coverage'))
            ->with('pageTitle', 'SkillPath')->with('breadcrumb', 'Hasil Pemetaan');
    }

    private function activeProfession($userId)
    {
        return DB::table('user_selected_professions as usp')
            ->join('professions as p', 'p.profession_id', '=', 'usp.profession_id')
            ->where('usp.user_id', $userId)->where('usp.is_active', 1)
            ->orderByDesc('usp.selected_at')->orderByDesc('usp.selection_id')
            ->first(['usp.profession_id', 'p.title', 'p.description']);
    }
}
