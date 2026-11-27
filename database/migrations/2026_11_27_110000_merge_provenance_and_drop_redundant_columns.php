<?php
// V3.2.1 — Normalisasi sisa: gabung tabel kembar dan hapus kolom cadangan.
//
// Tiga perubahan, semuanya tanpa kehilangan data:
//
// 1. profession_skill_sources digabung ke profession_skills.
//    Primary key kedua tabel identik (profession_id, skill_id) dan keduanya
//    selalu ditulis bersamaan, jadi ini satu entitas yang terpecah dua.
//    Lima kolom provenance dipindah ke profession_skills.
//
// 2. assessment_competencies.source_title dan source_url dihapus.
//    Nilainya menyalin assessment_source_register dengan kunci yang sama
//    (competency_code). Register sudah lengkap 15/15, jadi kolom ini tidak
//    pernah terpakai sebagai sumber.
//
// 3. assessment_lessons.source_url dihapus.
//    Melanggar 3NF: lesson_code -> competency_code -> source_url.
//    Nilai yang sama diulang pada setiap materi dalam satu kompetensi.
//
// Aman dijalankan berulang: setiap langkah memeriksa keberadaan kolom/tabel.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------- 1. Gabung profession_skill_sources -> profession_skills ----------
        if (Schema::hasTable('profession_skill_sources')) {
            Schema::table('profession_skills', function (Blueprint $table) {
                if (! Schema::hasColumn('profession_skills', 'source_name')) {
                    $table->string('source_name', 160)->default('Kurasi internal SkillPath')->after('is_core');
                }
                if (! Schema::hasColumn('profession_skills', 'source_url')) {
                    $table->string('source_url', 500)->nullable()->after('source_name');
                }
                if (! Schema::hasColumn('profession_skills', 'mapping_method')) {
                    $table->string('mapping_method', 100)->default('Kurasi administrator')->after('source_url');
                }
                if (! Schema::hasColumn('profession_skills', 'rationale')) {
                    $table->text('rationale')->nullable()->after('mapping_method');
                }
                if (! Schema::hasColumn('profession_skills', 'provenance_updated_at')) {
                    $table->timestamp('provenance_updated_at')->nullable()->after('rationale');
                }
            });

            // Pindahkan provenance. Baris tanpa padanan dibiarkan memakai nilai default.
            DB::statement('
                UPDATE profession_skills ps
                JOIN profession_skill_sources pss
                  ON pss.profession_id = ps.profession_id
                 AND pss.skill_id = ps.skill_id
                SET ps.source_name = pss.source_name,
                    ps.source_url = pss.source_url,
                    ps.mapping_method = pss.mapping_method,
                    ps.rationale = pss.rationale,
                    ps.provenance_updated_at = pss.updated_at
            ');

            Schema::dropIfExists('profession_skill_sources');
        }

        // ---------- 2. Hapus kolom cadangan di assessment_competencies ----------
        foreach (['source_title', 'source_url'] as $col) {
            if (Schema::hasColumn('assessment_competencies', $col)) {
                Schema::table('assessment_competencies', function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }

        // ---------- 3. Hapus source_url di assessment_lessons ----------
        if (Schema::hasColumn('assessment_lessons', 'source_url')) {
            Schema::table('assessment_lessons', function (Blueprint $table) {
                $table->dropColumn('source_url');
            });
        }
    }

    public function down(): void
    {
        // Tidak dipulihkan: kolom yang dihapus adalah duplikat dari sumber lain.
        // profession_skill_sources bisa dibuat ulang dari profession_skills
        // kalau benar-benar diperlukan.
    }
};
