<?php
// V3.0.0 M0.6 — infrastruktur Laravel di atas skema native
// Tabel sessions/cache/jobs/password_reset_tokens dengan user_id int unsigned
// (kompatibel dengan users.user_id native int unsigned — bukan bigint Laravel default)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            // native users.user_id = int unsigned → sesuaikan
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // cache_locks, jobs, job_batches, failed_jobs, chat_logs tidak dibuat:
        // aplikasi tidak memakai Cache::lock, tidak memanggil dispatch(), tidak memakai Bus::batch,
        // dan tutor Pathy tidak menyimpan riwayat percakapan. Migration
        // 2026_11_27_100000_drop_unused_tables menghapus sisa tabel ini pada basis data lama.

        // kolom Laravel standar yang dibutuhkan auth Breeze — additive ke skema native
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable();
            $table->string('remember_token', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (['chat_logs','failed_jobs','job_batches','jobs','cache_locks','cache','sessions','password_reset_tokens'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::enableForeignKeyConstraints();
    }
};
