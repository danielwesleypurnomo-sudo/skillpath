<?php
// V3.0.0 M1 — PlansController: porting 1:1 dari plans.php + actions/plan_action.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PlansController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $user = DB::table('users')->where('user_id', $userId)->first();
        $active = $this->activeProfession($userId);

        $editId = (int) $request->input('edit', 0);
        $edit = null;
        if ($editId) {
            $edit = DB::table('development_plans')->where('plan_id', $editId)->where('user_id', $userId)->first();
            if (! $edit) {
                return redirect()->route('plans')->with('flash_danger', 'Rencana tidak ditemukan.');
            }
        }

        $requestedSkill = (int) $request->input('skill_id', 0);
        $planFormValues = (array) ($edit ?? []);

        $focusProfession = $edit ? (int) $edit->profession_id : (int) ($active->profession_id ?? 0);
        $skills = [];
        if ($focusProfession) {
            $skills = DB::table('profession_skills as ps')
                ->join('skills as s', 's.skill_id', '=', 'ps.skill_id')
                ->where('ps.profession_id', $focusProfession)
                ->orderBy('s.name')->get(['s.skill_id', 's.name']);
        }
        $skillForEdit = null;
        if ($edit) {
            $skillForEdit = DB::table('professions')->where('profession_id', $focusProfession)->value('title');
        }

        $plans = DB::table('development_plans as dp')
            ->join('professions as p', 'p.profession_id', '=', 'dp.profession_id')
            ->leftJoin('skills as s', 's.skill_id', '=', 'dp.skill_id')
            ->where('dp.user_id', $userId)
            ->orderByRaw("(dp.status='completed')")
            ->orderByRaw("dp.target_date IS NULL")
            ->orderBy('dp.target_date')
            ->orderByDesc('dp.created_at')
            ->get(['dp.*', 'p.title as profession_title', 's.name as skill_name']);

        return view('plans', compact(
            'user', 'active', 'edit', 'editId', 'requestedSkill', 'planFormValues',
            'focusProfession', 'skills', 'plans', 'skillForEdit'
        ))->with('pageTitle', 'Catatan Rencana Pribadi | SkillPath')->with('breadcrumb', 'Catatan Rencana Pribadi');
    }

    public function store(Request $request)
    {
        $userId = auth()->id();
        $action = $request->input('action', '');
        $id = (int) $request->input('plan_id', 0);

        // delete / complete (identik V2.6.6)
        if (in_array($action, ['delete', 'complete'], true)) {
            if ($action === 'delete') {
                $affected = DB::table('development_plans')->where('plan_id', $id)->where('user_id', $userId)->delete();
            } else {
                $affected = DB::table('development_plans')->where('plan_id', $id)->where('user_id', $userId)
                    ->update(['status' => 'completed']);
            }
            return redirect()->route('plans')->with(
                $affected ? 'flash_success' : 'flash_warning',
                $affected ? 'Rencana berhasil diperbarui.' : 'Rencana tidak ditemukan.'
            );
        }

        if (! in_array($action, ['create', 'update'], true)) {
            abort(400);
        }

        $plan = null;
        if ($action === 'update') {
            $plan = DB::table('development_plans')->where('plan_id', $id)->where('user_id', $userId)->first();
            if (! $plan) {
                return redirect()->route('plans')->with('flash_danger', 'Rencana tidak ditemukan.');
            }
            $professionId = (int) $plan->profession_id;
        } else {
            $active = $this->activeProfession($userId);
            if (! $active) {
                return redirect()->route('professions')->with('flash_warning', 'Pilih profesi dahulu.');
            }
            $professionId = (int) $active->profession_id;
        }

        $title = trim($request->input('title', ''));
        $note = trim($request->input('action_note', ''));
        $skill = (int) $request->input('skill_id', 0);
        $date = trim($request->input('target_date', ''));
        $status = $request->input('status', 'planned');

        if ($title === '' || strlen($title) > 160 || $note === '' || strlen($note) > 3000
            || ! in_array($status, ['planned', 'in_progress', 'completed'], true)) {
            return redirect()->route('plans', $plan ? ['edit' => $id] : [])
                ->withInput()->with('flash_danger', 'Periksa target, tindakan, dan status rencana.');
        }
        if ($date !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return redirect()->route('plans', $plan ? ['edit' => $id] : [])
                ->withInput()->with('flash_danger', 'Tanggal target tidak valid.');
        }
        if ($skill) {
            $valid = DB::table('profession_skills')->where('profession_id', $professionId)->where('skill_id', $skill)->first();
            if (! $valid) {
                return redirect()->route('plans', $plan ? ['edit' => $id] : [])
                    ->withInput()->with('flash_danger', 'Keterampilan tidak terkait dengan profesi tersebut.');
            }
        }

        if ($action === 'update') {
            DB::table('development_plans')->where('plan_id', $id)->where('user_id', $userId)->update([
                'title' => $title, 'action_note' => $note, 'skill_id' => $skill ?: null,
                'target_date' => $date ?: null, 'status' => $status,
            ]);
        } else {
            $newId = DB::table('development_plans')->insertGetId([
                'user_id' => $userId, 'profession_id' => $professionId, 'skill_id' => $skill ?: null,
                'title' => $title, 'action_note' => $note, 'target_date' => $date ?: null, 'status' => $status,
            ]);
            $this->logEvent($userId, 'development_plan_created', 'development_plan', $newId);
            try {
                $this->createNotification($userId, 'activity_success', 'Rencana pengembangan dibuat',
                    'Rencana "' . $title . '" sudah tersimpan.', 'development_plan', $newId);
            } catch (\Throwable $e) { /* ignore */ }
        }

        return redirect()->route('plans')->with('flash_success', 'Rencana pengembangan disimpan.');
    }

    private function activeProfession($userId)
    {
        return DB::table('user_selected_professions as usp')
            ->join('professions as p', 'p.profession_id', '=', 'usp.profession_id')
            ->where('usp.user_id', $userId)->where('usp.is_active', 1)
            ->orderByDesc('usp.selected_at')->orderByDesc('usp.selection_id')
            ->first(['usp.profession_id', 'p.title', 'p.description']);
    }

    private function logEvent($userId, $eventType, $subjectType, $subjectId)
    {
        try {
            DB::table('user_activity_events')->insert([
                'user_id' => $userId, 'event_type' => $eventType,
                'subject_type' => $subjectType, 'subject_id' => $subjectId,
                'occurred_at' => now(),
            ]);
        } catch (\Throwable $e) { /* ignore */ }
    }

    private function createNotification($userId, $type, $title, $message, $entityType, $entityId)
    {
        try {
            DB::table('user_notifications')->insert([
                'user_id' => $userId, 'type' => $type, 'title' => $title,
                'message' => $message, 'entity_type' => $entityType, 'entity_id' => $entityId,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) { /* ignore */ }
    }
}
