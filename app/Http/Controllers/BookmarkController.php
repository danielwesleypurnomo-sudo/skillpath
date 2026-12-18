<?php
// V3.0.0 M1 — BookmarkController: porting 1:1 dari actions/bookmark_action.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookmarkController extends Controller
{
    public function toggle(Request $request)
    {
        $userId = auth()->id();
        $professionId = (int) $request->input('profession_id');
        $intent = $request->input('intent', '');
        $returnParam = (string) $request->input('return_to', '');
        $returnTo = in_array($returnParam, ['saved-professions', 'saved_professions.php'], true)
            ? '/saved-professions'
            : '/professions';

        $exists = DB::table('assessment_professions')
            ->where('profession_id', $professionId)->where('is_active', 1)->first();
        if (! $exists) {
            return redirect($returnTo)->with('flash_danger', 'Profesi tidak ditemukan.');
        }

        if ($intent === 'save') {
            $inserted = DB::table('bookmarked_professions')->insertOrIgnore([
                'user_id' => $userId, 'profession_id' => $professionId, 'created_at' => now(),
            ]);
            if ($inserted > 0) {
                $this->logEvent($userId, 'profession_bookmarked', 'profession', $professionId);
                try {
                    $this->createNotification($userId, 'activity_success', 'Profesi berhasil disimpan', 'Profesi ini sudah masuk ke daftar tersimpan.', 'profession', $professionId);
                } catch (\Throwable $e) { /* notifikasi gagal tidak menggagalkan bookmark */ }
            }
            return redirect($returnTo)->with('flash_success', 'Profesi ditambahkan ke daftar simpan.');
        }

        if ($intent === 'remove') {
            DB::table('bookmarked_professions')->where('user_id', $userId)->where('profession_id', $professionId)->delete();
            return redirect($returnTo)->with('flash_success', 'Profesi dihapus dari daftar simpan.');
        }

        return redirect($returnTo)->with('flash_danger', 'Aksi bookmark tidak dikenal.');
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
        DB::table('user_notifications')->insert([
            'user_id' => $userId, 'type' => $type, 'title' => $title,
            'message' => $message, 'entity_type' => $entityType, 'entity_id' => $entityId,
            'created_at' => now(),
        ]);
    }
}
