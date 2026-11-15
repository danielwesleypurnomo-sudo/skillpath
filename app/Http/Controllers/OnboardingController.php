<?php
// V3.0.0 M5-fix — OnboardingController: porting dari actions/onboarding_action.php V2.6.6 (JSON endpoint)
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class OnboardingController extends Controller
{
    public function store(Request $request)
    {
        $userId = auth()->id();
        $action = (string) $request->input('action', '');

        try {
            switch ($action) {
                case 'start':
                    DB::table('user_onboarding')->updateOrInsert(
                        ['user_id' => $userId],
                        ['status' => 'in_progress', 'current_step' => 0, 'started_at' => now(),
                         'last_seen_at' => now(), 'completed_at' => null, 'dismissed_at' => null]
                    );
                    break;

                case 'step':
                    $step = max(0, min(4, (int) $request->input('step', 0)));
                    DB::table('user_onboarding')
                        ->where('user_id', $userId)->where('status', 'in_progress')
                        ->update(['current_step' => $step, 'last_seen_at' => now()]);
                    break;

                case 'complete':
                    DB::table('user_onboarding')
                        ->where('user_id', $userId)
                        ->update(['status' => 'completed', 'current_step' => 4,
                                  'completed_at' => now(), 'last_seen_at' => now()]);
                    break;

                case 'skip':
                    DB::table('user_onboarding')->updateOrInsert(
                        ['user_id' => $userId],
                        ['status' => 'skipped', 'current_step' => 0, 'dismissed_at' => now(), 'last_seen_at' => now()]
                    );
                    break;

                default:
                    return response()->json(['ok' => false, 'message' => 'Aksi tutorial tidak dikenal.'], 400);
            }

            return response()->json(['ok' => true, 'action' => $action]);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['ok' => false, 'message' => 'Progres tutorial tidak dapat disimpan.'], 500);
        }
    }
}
