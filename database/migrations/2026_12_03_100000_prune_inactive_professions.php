<?php
// V3.2.1 — Membersihkan 8 profesi non-aktif beserta relasinya agar database hanya menyimpan profesi aktif.
//
// Latar belakang:
//   Hanya 5 profesi yang aktif memiliki paket asesmen & materi (assessment_professions.is_active = 1):
//     1 (Data Analyst), 2 (Business Analyst), 3 (UX Designer),
//     7 (Software QA Analyst), 11 (Web Developer).
//   Delapan profesi katalog lama (4, 5, 6, 8, 9, 10, 12, 13) tidak pernah tampil di halaman user,
//   tetapi masih tersimpan di tabel professions, profession_skills, reference_resources,
//   dan beberapa pilihan demo di user_selected_professions.
//
// Aman dijalankan berulang (idempoten): jika seluruh profesi sudah aktif, migration tidak mengubah apa pun.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const FALLBACK_MAP = [
        4  => 2,   // Systems Analyst -> Business Analyst
        5  => 1,   // Business Intelligence Analyst -> Data Analyst
        6  => 1,   // Database Administrator -> Data Analyst
        8  => 11,  // Software Developer -> Web Developer
        9  => 7,   // Information Security Analyst -> Software QA Analyst
        10 => 2,   // IT Project Manager -> Business Analyst
        12 => 1,   // Data Warehousing Specialist -> Data Analyst
        13 => 11,  // Network Administrator -> Web Developer
    ];

    public function up(): void
    {
        $activeIds = DB::table('assessment_professions')
            ->where('is_active', 1)
            ->pluck('profession_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (empty($activeIds)) {
            return;
        }

        $inactiveIds = DB::table('professions')
            ->whereNotIn('profession_id', $activeIds)
            ->pluck('profession_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (empty($inactiveIds)) {
            return;
        }

        DB::transaction(function () use ($activeIds, $inactiveIds) {
            // 1. Rapikan user_selected_professions yang merujuk profesi non-aktif
            $selections = DB::table('user_selected_professions')
                ->whereIn('profession_id', $inactiveIds)
                ->orderBy('selection_id')
                ->get();

            foreach ($selections as $sel) {
                $targetId = self::FALLBACK_MAP[(int) $sel->profession_id] ?? $activeIds[0];
                if (! in_array($targetId, $activeIds, true)) {
                    $targetId = $activeIds[0];
                }

                if ((int) $sel->is_active === 1) {
                    $existingActive = DB::table('user_selected_professions')
                        ->where('user_id', $sel->user_id)
                        ->whereIn('profession_id', $activeIds)
                        ->orderByDesc('selected_at')
                        ->orderByDesc('selection_id')
                        ->first();

                    if ($existingActive) {
                        DB::table('user_selected_professions')
                            ->where('selection_id', $existingActive->selection_id)
                            ->update(['is_active' => 1]);
                        DB::table('user_selected_professions')
                            ->where('selection_id', $sel->selection_id)
                            ->delete();
                    } else {
                        DB::table('user_selected_professions')
                            ->where('selection_id', $sel->selection_id)
                            ->update(['profession_id' => $targetId]);
                    }
                } else {
                    DB::table('user_selected_professions')
                        ->where('selection_id', $sel->selection_id)
                        ->delete();
                }
            }

            // 2. Hapus bookmark & relasi skill milik profesi non-aktif
            DB::table('bookmarked_professions')->whereIn('profession_id', $inactiveIds)->delete();
            DB::table('profession_skills')->whereIn('profession_id', $inactiveIds)->delete();

            // 3. Hapus sumber referensi milik profesi non-aktif beserta relasi resource_skills
            $inactiveResourceIds = DB::table('reference_resources')
                ->whereIn('profession_id', $inactiveIds)
                ->pluck('resource_id')
                ->all();

            if (! empty($inactiveResourceIds)) {
                DB::table('resource_skills')->whereIn('resource_id', $inactiveResourceIds)->delete();
                DB::table('reference_resources')->whereIn('resource_id', $inactiveResourceIds)->delete();
            }

            // 4. Pastikan tidak ada assessment_professions non-aktif tersisa
            DB::table('assessment_professions')->whereIn('profession_id', $inactiveIds)->delete();

            // 5. Hapus 8 profesi non-aktif dari tabel master professions
            DB::table('professions')->whereIn('profession_id', $inactiveIds)->delete();

            // 6. Hapus kategori kosong (Cybersecurity, Project Management)
            $usedCategoryIds = DB::table('professions')
                ->distinct()
                ->pluck('category_id')
                ->all();

            if (! empty($usedCategoryIds)) {
                DB::table('profession_categories')
                    ->whereNotIn('category_id', $usedCategoryIds)
                    ->delete();
            }
        });
    }

    public function down(): void
    {
        // Data katalog non-aktif dapat dipulihkan dari database/skillpath_v266_data.sql bila diperlukan.
    }
};
