<?php
// V3.0.0 M5-fix — GamificationService: porting dari includes/gamification.php V2.6.6
// Badge otomatis disinkronkan tiap user mencatat pengalaman/refleksi/memilih profesi,
// dan tiap badge baru memunculkan notifikasi badge_earned.
namespace App\Services;

use Illuminate\Support\Facades\DB;

class GamificationService
{
    /** Beri badge berdasar code. Idempoten (INSERT IGNORE). Return true bila baru diberikan. */
    public static function award(int $userId, string $code): bool
    {
        $badge = DB::table('achievements')->where('code', $code)->where('is_active', 1)->first();
        if (! $badge) return false;

        $exists = DB::table('user_achievements')
            ->where('user_id', $userId)->where('achievement_id', $badge->achievement_id)->exists();
        if ($exists) return false;

        DB::table('user_achievements')->insert([
            'user_id' => $userId, 'achievement_id' => $badge->achievement_id,
        ]);

        // Notifikasi badge_earned (native: gamification.php sp_award)
        try {
            DB::table('user_notifications')->insert([
                'user_id' => $userId, 'type' => 'badge_earned',
                'title' => 'Badge baru diperoleh: ' . $badge->title,
                'message' => 'Kamu berhasil memperoleh badge ' . $badge->title . '.',
                'entity_type' => 'achievement', 'entity_id' => $badge->achievement_id,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) { report($e); }

        return true;
    }

    /** Sinkronisasi badge otomatis (native: sp_sync_achievements). */
    public static function sync(int $userId): void
    {
        $experienceCount = (int) DB::table('experiences')->where('user_id', $userId)->count();
        if ($experienceCount > 0) self::award($userId, 'LANGKAH_PERTAMA');
        if ($experienceCount >= 5) self::award($userId, 'KOLEKTOR_KONTEKS');

        $reflectionCount = (int) DB::table('reflections')->where('user_id', $userId)->count();
        if ($reflectionCount > 0) self::award($userId, 'PERENUNG');

        $professions = (int) DB::table('user_selected_professions')->where('user_id', $userId)->distinct('profession_id')->count('profession_id');
        if ($professions >= 3) self::award($userId, 'TIGA_ARAH');

        if (self::hasTwoAdjacentWeeks(self::reflectionWeeks($userId))) {
            self::award($userId, 'RITME_REFLEKSI');
        }
    }

    /** Minggu (ISO) yang memiliki refleksi — native: sp_reflection_weeks. */
    public static function reflectionWeeks(int $userId): array
    {
        $rows = DB::table('reflections')
            ->where('user_id', $userId)
            ->whereNotNull('created_at')
            ->selectRaw("DISTINCT YEARWEEK(created_at, 3) as yw")
            ->orderBy('yw')->get();
        return $rows->map(fn ($r) => (int) $r->yw)->all();
    }

    /** Dua minggu beruntun — native: sp_has_two_adjacent_weeks. */
    public static function hasTwoAdjacentWeeks(array $weeks): bool
    {
        foreach ($weeks as $yw) {
            if (in_array($yw + 1, $weeks, true)) return true;
        }
        return false;
    }
}
