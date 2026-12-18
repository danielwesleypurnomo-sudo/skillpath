<?php
// V3.0.0 M3 — ExperienceController: porting 1:1 dari experience_form.php + experience_action.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExperienceController extends Controller
{
    public function form(Request $request)
    {
        $userId = auth()->id();
        $experience = null;
        $selectedActivities = [];
        $selectedTools = [];

        $id = (int) $request->input('id', 0);
        if ($id) {
            $experience = DB::table('experiences')->where('experience_id', $id)->where('user_id', $userId)->first();
            if (! $experience) {
                return redirect()->route('profile')->with('flash_danger', 'Pengalaman tidak ditemukan.');
            }
            $selectedActivities = DB::table('experience_activities')->where('experience_id', $id)->pluck('activity_id')->all();
            $selectedTools = DB::table('experience_tools')->where('experience_id', $id)->pluck('tool_id')->all();
        } else {
            $experience = (object) [
                'title' => '', 'experience_type' => '', 'institution' => '',
                'start_date' => '', 'end_date' => '', 'description' => '', 'project_url' => '',
            ];
        }

        $activities = DB::table('activities')->orderBy('name')->get();
        $tools = DB::table('tools')->orderBy('name')->get();

        return view('experience_form', compact(
            'experience', 'selectedActivities', 'selectedTools', 'activities', 'tools', 'id'
        ))->with('pageTitle', 'SkillPath')->with('breadcrumb', $id ? 'Edit Pengalaman' : 'Tambah Pengalaman');
    }

    public function store(Request $request)
    {
        $userId = auth()->id();
        $id = (int) $request->input('experience_id', 0);

        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'experience_type' => 'required|string|max:80',
            'institution' => 'required|string|max:160',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:3000',
            'project_url' => 'nullable|url|max:500',
            'activity_ids' => 'required|array|min:1',
            'activity_ids.*' => 'integer|exists:activities,activity_id',
            'tool_ids' => 'nullable|array',
            'tool_ids.*' => 'integer|exists:tools,tool_id',
        ], [
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'activity_ids.required' => 'Pilih minimal satu aktivitas yang kamu lakukan.',
        ]);

        if ($id) {
            // Verifikasi kepemilikan sebelum memulai transaksi
            $exists = DB::table('experiences')->where('experience_id', $id)->where('user_id', $userId)->exists();
            if (! $exists) {
                return redirect()->route('profile')->with('flash_danger', 'Pengalaman tidak ditemukan.');
            }
        }

        DB::beginTransaction();
        try {
            if ($id) {
                DB::table('experiences')->where('experience_id', $id)->where('user_id', $userId)->update([
                    'title' => $validated['title'],
                    'experience_type' => $validated['experience_type'],
                    'institution' => $validated['institution'],
                    'start_date' => $validated['start_date'] ?? null,
                    'end_date' => $validated['end_date'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'project_url' => $validated['project_url'] ?? null,
                    'updated_at' => now(),
                ]);
                DB::table('experience_activities')->where('experience_id', $id)->delete();
                DB::table('experience_tools')->where('experience_id', $id)->delete();
            } else {
                $id = DB::table('experiences')->insertGetId([
                    'user_id' => $userId,
                    'title' => $validated['title'],
                    'experience_type' => $validated['experience_type'],
                    'institution' => $validated['institution'],
                    'start_date' => $validated['start_date'] ?? null,
                    'end_date' => $validated['end_date'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'project_url' => $validated['project_url'] ?? null,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            // Relasi aktivitas & tools (identik V2.6.6: hapus-lalu-insert dalam transaksi)
            foreach ($validated['activity_ids'] as $aid) {
                DB::table('experience_activities')->insertOrIgnore(['experience_id' => $id, 'activity_id' => $aid]);
            }
            foreach ($validated['tool_ids'] ?? [] as $tid) {
                DB::table('experience_tools')->insertOrIgnore(['experience_id' => $id, 'tool_id' => $tid]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        // Badge otomatis (native: experience_action.php sp_sync_achievements + JEMBATAN)
        \App\Services\GamificationService::sync($userId);
        \App\Services\GamificationService::award($userId, 'JEMBATAN');

        return redirect()->route('profile')->with('flash_success', 'Pengalaman berhasil disimpan.');
    }

    public function destroy(Request $request, int $id)
    {
        $uid = auth()->id();
        // Delete menyertakan user_id (ownership check — identik V2.6.6)
        $affected = DB::table('experiences')->where('experience_id', $id)->where('user_id', $uid)->delete();
        return redirect()->route('profile')->with(
            $affected ? 'flash_success' : 'flash_danger',
            $affected ? 'Pengalaman berhasil dihapus.' : 'Pengalaman tidak ditemukan.'
        );
    }
}
