<?php
// V3.0.0 M1 — ReflectionController: porting 1:1 dari reflections.php + reflection_action.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReflectionController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $active = $this->activeProfession($userId);
        $edit = null;
        $editId = (int) $request->input('edit', 0);
        if ($editId) {
            $edit = DB::table('reflections')->where('reflection_id', $editId)->where('user_id', $userId)->first();
        }
        $reflectionFormValues = (array) ($edit ?? []);
        $items = [];
        if ($active) {
            $items = DB::table('reflections')->where('user_id', $userId)->where('profession_id', $active->profession_id)
                ->orderByDesc('created_at')->get();
        }

        // ritme refleksi (minggu beruntun) — logika sederhana dari gamification.php
        $rhythm = 0;
        if ($active) {
            $weeks = DB::table('reflections')->where('user_id', $userId)
                ->where('profession_id', $active->profession_id)
                ->selectRaw('DISTINCT YEARWEEK(created_at, 1) as yw')->pluck('yw');
            $rhythm = $weeks->count();
        }

        return view('reflections', compact(
            'active', 'edit', 'editId', 'reflectionFormValues', 'items', 'rhythm'
        ))->with('pageTitle', 'SkillPath')->with('breadcrumb', 'Refleksi Saya');
    }

    public function store(Request $request)
    {
        $userId = auth()->id();
        $action = $request->input('action', '');
        $id = (int) $request->input('reflection_id', 0);

        if ($action === 'delete') {
            DB::table('reflections')->where('reflection_id', $id)->where('user_id', $userId)->delete();
            return redirect()->route('reflections')->with('flash_success', 'Refleksi sudah dihapus.');
        }

        $title = trim($request->input('title', ''));
        $content = trim($request->input('content', ''));
        $note = trim($request->input('development_note', ''));
        if ($title === '' || $content === '') {
            return redirect()->route('reflections', $id ? ['edit' => $id] : [])
                ->withInput()->with('flash_danger', 'Judul dan isi refleksi wajib diisi.');
        }

        if ($action === 'update') {
            DB::table('reflections')->where('reflection_id', $id)->where('user_id', $userId)->update([
                'title' => $title, 'content' => $content,
                'development_note' => $note ?: null, 'updated_at' => now(),
            ]);
            return redirect()->route('reflections')->with('flash_success', 'Refleksi sudah diperbarui.');
        }

        $active = $this->activeProfession($userId);
        if (! $active) {
            return redirect()->route('professions')->with('flash_warning', 'Pilih profesi terlebih dahulu.');
        }
        $newId = DB::table('reflections')->insertGetId([
            'user_id' => $userId, 'profession_id' => $active->profession_id,
            'title' => $title, 'content' => $content, 'development_note' => $note ?: null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->logEvent($userId, 'reflection_created', 'reflection', $newId);
        try {
            $this->createNotification($userId, 'activity_success', 'Refleksi berhasil disimpan',
                'Refleksi "' . $title . '" sudah tersimpan.', 'reflection', $newId);
        } catch (\Throwable $e) { /* ignore */ }

        // Badge otomatis (native: reflection_action.php → gamification)
        \App\Services\GamificationService::sync($userId);

        return redirect()->route('reflections')->with('flash_success', 'Refleksi berhasil disimpan.');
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
                'user_id' => $userId, 'event_name' => $eventType,
                'entity_type' => $subjectType, 'entity_id' => $subjectId,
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
