<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // 1. Tambah indeks komposit untuk mempercepat pagination & sorting di Panel Admin
        $this->addIndexIfMissing('assessment_attempts', 'ix_attempt_status_submitted', '(`status`, `submitted_at`)');
        $this->addIndexIfMissing('users', 'ix_users_role_created', '(`role`, `created_at`)');

        // 2. Selaraskan nilai default kolom & data lama dari O*NET / IBM SkillsBuild ke SkillsCommons
        if (Schema::hasTable('professions')) {
            DB::statement("ALTER TABLE `professions` MODIFY COLUMN `source` VARCHAR(100) NOT NULL DEFAULT 'SkillsCommons'");
            DB::table('professions')
                ->where('source', 'like', '%O*NET%')
                ->update(['source' => 'SkillsCommons']);
        }

        if (Schema::hasTable('assessment_professions')) {
            DB::statement("ALTER TABLE `assessment_professions` MODIFY COLUMN `curriculum_provider` VARCHAR(120) NOT NULL DEFAULT 'SkillsCommons (CC BY)'");
        }

        if (Schema::hasTable('assessment_lesson_guides')) {
            DB::statement("ALTER TABLE `assessment_lesson_guides` MODIFY COLUMN `authoring_note` VARCHAR(180) NOT NULL DEFAULT 'Naskah orisinal SkillPath; acuan topik SkillsCommons (CC BY)'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $this->dropIndexIfExists('assessment_attempts', 'ix_attempt_status_submitted');
        $this->dropIndexIfExists('users', 'ix_users_role_created');
    }

    private function addIndexIfMissing(string $table, string $indexName, string $columnsSql): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }
        $exists = DB::selectOne(
            'SELECT COUNT(*) AS cnt FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
            [$table, $indexName]
        );
        if ((int) ($exists->cnt ?? 0) === 0) {
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` {$columnsSql}");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }
        $exists = DB::selectOne(
            'SELECT COUNT(*) AS cnt FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
            [$table, $indexName]
        );
        if ((int) ($exists->cnt ?? 0) > 0) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
};
