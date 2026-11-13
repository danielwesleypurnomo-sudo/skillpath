<?php
// V3.0.0 Migrasi 1:1 versi 2 — strategi "native schema as truth":
// Membangun ulang tabel SkillPath dengan struktur NATIVE persis (dump --no-data dari skillpath_v266),
// sehingga import data native 1:1 tanpa masalah urutan/kolom. Tabel infrastruktur Laravel
// (sessions, cache, jobs, password_reset_tokens) dibuat terpisah oleh migration bawaan.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Hapus semua tabel SkillPath yang dibuat migration M0 (struktur sudah tidak dipakai)
        $drop = ['chat_logs','resource_skills','profession_skill_sources','user_onboarding',
            'user_notifications','user_activity_events','development_plans','bookmarked_professions',
            'user_achievements','achievements','assessment_lesson_progress','assessment_assignments',
            'assessment_attempt_items','assessment_attempts','assessment_questions',
            'assessment_source_register','assessment_lesson_guides','assessment_lessons',
            'assessment_competencies','assessment_professions','reference_resources','reflections',
            'user_selected_professions','experience_tools','experience_activities','experiences',
            'tools','activity_skill_mapping','activities','profession_skills','skills',
            'professions','profession_categories'];
        foreach ($drop as $t) {
            DB::statement("DROP TABLE IF EXISTS `{$t}`");
        }

        // 2. Buat ulang dengan skema native persis (dump --no-data, tanpa USE/CREATE DB)
        $sql = file_get_contents(base_path('database/migrations/native_schema_v266.sql'));
        DB::unprepared($sql);

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Tidak didukung — native schema adalah sumber kebenaran migrasi 1:1
    }
};
