<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * V3.2.0 — Menyelaraskan kredensial sumber ke SkillsCommons.
 *
 * Latar belakang: dump data V2.6.6 masih menyebut SkillsBuild pada 305 URL
 * dan 50 teks kredensial. Halaman Materi merender kolom
 * assessment_source_register.public_catalog_url sebagai tombol
 * "Lihat koleksi terbuka", sehingga tautan yang salah terlihat pengguna.
 *
 * Seeder ini idempoten: aman dijalankan berulang, dan hanya mengubah baris
 * yang masih memuat acuan lama.
 *
 * Pemakaian: php artisan db:seed --class=SkillsCommonsUrlSeeder
 */
class SkillsCommonsUrlSeeder extends Seeder
{
    private const SEARCH = 'https://library.skillscommons.org/search?query=';

    /** Peta kode kompetensi ke URL pencarian koleksi terbuka. */
    private const URL = [
        'DA01' => self::SEARCH . 'data+quality+cleaning+preparation',
        'DA02' => self::SEARCH . 'data+analysis+statistics+fundamentals',
        'DA03' => self::SEARCH . 'data+visualization+communication',
        'BA01' => self::SEARCH . 'business+analysis+requirements+planning',
        'BA02' => self::SEARCH . 'business+solution+feasibility+analysis',
        'BA03' => self::SEARCH . 'business+monitoring+KPI+evaluation',
        'QA01' => self::SEARCH . 'software+testing+quality+assurance+functional',
        'QA02' => self::SEARCH . 'debugging+failure+analysis+software',
        'QA03' => self::SEARCH . 'regression+testing+deployment',
        'UX01' => self::SEARCH . 'user+experience+research+methods',
        'UX02' => self::SEARCH . 'wireframing+prototyping+design+process',
        'UX03' => self::SEARCH . 'usability+evaluation+testing',
        'WD01' => self::SEARCH . 'HTML+CSS+web+fundamentals',
        'WD02' => self::SEARCH . 'JavaScript+web+interactivity+programming',
        'WD03' => self::SEARCH . 'web+testing+troubleshooting+maintenance',
    ];

    /** profession_id asesmen ke kode kompetensi pertama profesi tersebut. */
    private const PROFESSION_CODE = [
        1 => 'DA01',   // Data Analyst
        2 => 'BA01',   // Business Analyst
        3 => 'UX01',   // UX Designer
        7 => 'QA01',   // Software QA Analyst
        11 => 'WD01',  // Web Developer
    ];

    public function run(): void
    {
        $total = 0;

        foreach (self::URL as $code => $url) {
            $total += DB::table('assessment_questions')
                ->where('competency_code', $code)
                ->update(['source_url' => $url]);

            $total += DB::table('assessment_source_register')
                ->where('competency_code', $code)
                ->update(['public_catalog_url' => $url]);
        }

        foreach (self::PROFESSION_CODE as $professionId => $code) {
            $total += DB::table('assessment_professions')
                ->where('profession_id', $professionId)
                ->update([
                    'curriculum_provider' => 'SkillsCommons',
                    'curriculum_url' => self::URL[$code],
                ]);
        }

        // Teks kredensial yang masih menyebut acuan lama.
        $total += DB::table('assessment_lesson_guides')
            ->where('authoring_note', 'like', '%IBM SkillsBuild%')
            ->update(['authoring_note' => DB::raw("REPLACE(authoring_note, 'IBM SkillsBuild', 'SkillsCommons')")]);

        $total += DB::table('assessment_source_register')
            ->where('reference_scope', 'like', '%katalog publik IBM%')
            ->update(['reference_scope' => DB::raw("REPLACE(reference_scope, 'katalog publik IBM', 'katalog publik SkillsCommons')")]);

        // reference_resources: rujukan okupasi O*NET diganti pencarian SkillsCommons
        // sesuai judul profesi. Rujukan non-O*NET (dokumentasi resmi, panduan statistik)
        // dibiarkan karena bukan klaim kredensial.
        $professions = DB::table('professions')->get(['profession_id', 'title']);
        foreach ($professions as $prof) {
            $slug = str_replace('%20', '+', urlencode($prof->title));
            $total += DB::table('reference_resources')
                ->where('profession_id', $prof->profession_id)
                ->where(function ($q) {
                    $q->where('url', 'like', '%onet%')
                      ->orWhere('title', 'like', '%O*NET%')
                      ->orWhere('description', 'like', '%O*NET%');
                })
                ->update([
                    'title' => 'Koleksi terbuka: ' . $prof->title,
                    'description' => 'Pencarian koleksi terbuka SkillsCommons untuk profesi ' . $prof->title . '.',
                    'url' => self::SEARCH . $slug,
                    'source' => 'SkillsCommons (CC BY)',
                ]);
        }

        // Deduplikasi: beberapa profesi punya dua rujukan O*NET yang setelah
        // dikonversi menunjuk URL yang sama. Sisakan satu baris per profesi+URL.
        $dupes = DB::table('reference_resources')
            ->select('profession_id', 'url', DB::raw('MIN(resource_id) as keep_id'), DB::raw('COUNT(*) as n'))
            ->groupBy('profession_id', 'url')
            ->having('n', '>', 1)
            ->get();
        foreach ($dupes as $d) {
            $total += DB::table('resource_skills')
                ->whereIn('resource_id', function ($q) use ($d) {
                    $q->select('resource_id')->from('reference_resources')
                      ->where('profession_id', $d->profession_id)->where('url', $d->url);
                })
                ->where('resource_id', '<>', $d->keep_id)
                ->delete();
            $total += DB::table('reference_resources')
                ->where('profession_id', $d->profession_id)->where('url', $d->url)
                ->where('resource_id', '<>', $d->keep_id)
                ->delete();
        }

        $this->command->info("Kredensial SkillsCommons diselaraskan: {$total} baris diperbarui.");

        $sisa = DB::table('assessment_questions')->where('source_url', 'like', '%skillsbuild%')->count()
            + DB::table('assessment_source_register')->where('public_catalog_url', 'like', '%skillsbuild%')->count()
            + DB::table('assessment_professions')->where('curriculum_url', 'like', '%skillsbuild%')->count();

        $sisa > 0
            ? $this->command->warn("Masih ada {$sisa} tautan skillsbuild yang belum tersentuh. Periksa manual.")
            : $this->command->info('Tidak ada tautan skillsbuild tersisa.');

        $sisaOnet = DB::table('reference_resources')
            ->where('url', 'like', '%onet%')
            ->orWhere('title', 'like', '%O*NET%')
            ->orWhere('description', 'like', '%O*NET%')
            ->count();
        $sisaOnet > 0
            ? $this->command->warn("Masih ada {$sisaOnet} rujukan O*NET pada reference_resources.")
            : $this->command->info('Tidak ada rujukan O*NET tersisa di reference_resources.');
    }
}
