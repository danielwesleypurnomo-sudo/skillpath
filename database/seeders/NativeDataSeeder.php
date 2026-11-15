<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\File;

/**
 * V3.0.0 — Import data demo native V2.6.6 ke dalam database.
 *
 * Menjalankan file SQL `database/skillpath_v266_data.sql` (ikut dalam repo)
 * terhadap koneksi database aktif. Dijalankan setelah `php artisan migrate`
 * karena hanya mengisi data (tanpa CREATE TABLE).
 *
 * Pemakaian: php artisan db:seed --class=NativeDataSeeder
 */
class NativeDataSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = database_path('skillpath_v266_data.sql');

        if (! File::exists($sqlPath)) {
            $this->command->error("File data tidak ditemukan: $sqlPath");
            $this->command->error('Salin dump data native V2.6.6 ke database/skillpath_v266_data.sql terlebih dahulu.');
            return;
        }

        $this->command->info('Mengimpor data demo native V2.6.6 ...');

        $mysql = config('database.connections.mysql');
        $dump = File::get($sqlPath);

        // Jalankan pernyataan lewat PDO agar tidak tergantung binary mysql.exe
        $pdo = new \PDO(
            "mysql:host={$mysql['host']};port={$mysql['port']};dbname={$mysql['database']};charset=utf8mb4",
            $mysql['username'],
            $mysql['password'],
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION],
        );

        // Idempoten: kosongkan tabel SkillPath sebelum import (infra Laravel dibiarkan)
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
        $infra = ['migrations', 'password_reset_tokens', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'];
        foreach ($tables as $t) {
            if (! in_array($t, $infra, true)) {
                $pdo->exec("TRUNCATE TABLE `$t`");
            }
        }

        // Pisahkan pernyataan: dump dibuat mysqldump — aman dipecah pada ";\n"
        $statements = preg_split('/;\s*[\r\n]+/', $dump);
        $done = 0;
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '' || str_starts_with($stmt, '/*')) continue;
            $pdo->exec($stmt);
            $done++;
        }

        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info("Selesai — $done pernyataan SQL dieksekusi.");
        $this->command->table(['Tabel'], [
            ['users'], ['professions'], ['assessment_questions'], ['assessment_lessons'],
            ['experiences'], ['reflections'], ['achievements'],
        ])->setDefinition(['data demo native tersedia di']);
    }
}
