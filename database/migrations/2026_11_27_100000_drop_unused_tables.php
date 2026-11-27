<?php
// V3.2.0 — Membersihkan tabel yang tidak dipakai aplikasi.
//
// Tujuh tabel di bawah tidak pernah di-query oleh kode aplikasi mana pun
// (diverifikasi dengan grep ke seluruh app/, resources/views/, routes/):
//   reflections         -> fitur refleksi bebas dihapus pada iterasi kedua
//   development_plans   -> fitur rencana pengembangan pribadi dihapus
//   user_onboarding     -> alur onboarding tidak pernah dibangun
//   chat_logs           -> tutor Pathy menjawab tanpa menyimpan riwayat
//   cache_locks         -> tidak ada pemakaian Cache::lock
//   jobs, job_batches, failed_jobs -> tidak ada dispatch() maupun Bus::batch
//
// Untuk instalasi baru, tabel ini memang tidak lagi dibuat: native_schema_v266.sql
// dan 2026_11_13_120000_create_infra_tables.php sudah dibersihkan. Migration ini
// berfungsi membersihkan basis data yang sudah terlanjur memilikinya.
//
// Aman dijalankan berulang: seluruh drop memakai if exists.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'chat_logs',
        'failed_jobs',
        'job_batches',
        'jobs',
        'cache_locks',
        'development_plans',
        'reflections',
        'user_onboarding',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (self::TABLES as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Tidak dipulihkan: tabel ini tidak punya peran di aplikasi.
        // Kalau suatu saat dibutuhkan lagi, buat migration baru dengan struktur eksplisit.
    }
};
