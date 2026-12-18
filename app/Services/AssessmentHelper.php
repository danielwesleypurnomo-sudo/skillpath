<?php
// V3.0.0 M1 — helper porting dari includes/assessment.php V2.6.6 (logika identik)
namespace App\Services;

use Illuminate\Support\Facades\DB;

class AssessmentHelper
{
    private static ?array $professionsCache = null;
    private static array $competenciesCache = [];

    public static function clearRequestCache(): void
    {
        self::$professionsCache = null;
        self::$competenciesCache = [];
    }

    public static function pilotMode(): bool
    {
        return config('skillpath.assessment_review_mode', 'draft') !== 'approved';
    }

    public static function reviewModeLabel(): string
    {
        return self::pilotMode() ? 'Uji coba instrumen (soal draf)' : 'Seleksi editorial internal';
    }

    public static function packageLabel(string $package): string
    {
        return $package === 'A' ? 'Asesmen Awal' : ($package === 'B' ? 'Tes Ulang' : 'Tes tidak dikenal');
    }

    public static function professions(): array
    {
        if (self::$professionsCache !== null) {
            return self::$professionsCache;
        }

        return self::$professionsCache = DB::table('assessment_professions as ap')
            ->join('professions as p', 'p.profession_id', '=', 'ap.profession_id')
            ->where('ap.is_active', 1)->orderBy('ap.profession_id')
            ->get(['p.profession_id', 'p.title', 'p.description', 'ap.curriculum_provider', 'ap.curriculum_url'])
            ->map(fn ($r) => (array) $r)->all();
    }

    public static function profession(int $professionId): ?array
    {
        foreach (self::professions() as $prof) {
            if ((int) $prof['profession_id'] === $professionId) {
                return $prof;
            }
        }
        return null;
    }

    public static function competencies(int $professionId): array
    {
        if (isset(self::$competenciesCache[$professionId])) {
            return self::$competenciesCache[$professionId];
        }

        return self::$competenciesCache[$professionId] = DB::table('assessment_competencies as c')
            ->leftJoin('assessment_source_register as s', 's.competency_code', '=', 'c.competency_code')
            ->where('c.profession_id', $professionId)
            ->orderBy('c.sort_order')
            ->get([
                'c.competency_code', 'c.profession_id', 'c.title', 'c.objective',
                'c.indicator', 'c.sort_order',
                's.catalog_course_titles as source_title',
                's.public_catalog_url as source_url',
            ])->map(fn ($r) => (array) $r)->all();
    }

    public static function attempt($userId, int $professionId, string $package): ?array
    {
        $r = DB::table('assessment_attempts')->where('user_id', $userId)
            ->where('profession_id', $professionId)->where('package', $package)->limit(1)->first();
        return $r ? (array) $r : null;
    }

    public static function scores(int $attemptId): array
    {
        return DB::table('assessment_attempt_items as i')
            ->join('assessment_competencies as c', 'c.competency_code', '=', 'i.competency_code')
            ->where('i.attempt_id', $attemptId)
            ->groupBy('c.competency_code', 'c.title', 'c.objective')
            ->orderBy('c.competency_code')
            ->get([
                'c.competency_code', 'c.title', 'c.objective',
                DB::raw('SUM(i.points_max) as possible'),
                DB::raw('SUM(i.points_awarded) as earned'),
                DB::raw('COUNT(*) as question_count'),
                DB::raw('ROUND(100*SUM(i.points_awarded)/NULLIF(SUM(i.points_max),0),2) as percent'),
            ])->map(fn ($r) => (array) $r)->all();
    }

    public static function status(float $score): string
    {
        if ($score < 60) return 'Perlu penguatan dasar';
        if ($score < 80) return 'Perlu penguatan penerapan';
        return 'Hasil kuat pada tes ini';
    }

    public static function badgeClass(float $score): string
    {
        return $score < 60 ? 'warning' : ($score < 80 ? 'primary' : 'success');
    }

    public static function draftCount(): int
    {
        return DB::table('assessment_questions')->where('review_status', 'draft')->count();
    }

    public static function approvedCount(): int
    {
        return DB::table('assessment_questions')->where('review_status', 'approved')->count();
    }

    public static function sourceRows(): array
    {
        try {
            return DB::table('assessment_competencies as c')
                ->join('assessment_professions as ap', function ($j) {
                    $j->on('ap.profession_id', '=', 'c.profession_id')->where('ap.is_active', 1);
                })
                ->join('professions as p', 'p.profession_id', '=', 'c.profession_id')
                ->leftJoin('assessment_source_register as s', 's.competency_code', '=', 'c.competency_code')
                ->orderBy('p.title')->orderBy('c.sort_order')
                ->get([
                    'p.title as profession', 'c.competency_code', 'c.title as competency',
                    's.catalog_course_titles as source_title',
                    's.public_catalog_url as source_url',
                    's.reference_scope', 's.verification_level',
                ])->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return DB::table('assessment_competencies as c')
                ->join('assessment_professions as ap', function ($j) {
                    $j->on('ap.profession_id', '=', 'c.profession_id')->where('ap.is_active', 1);
                })
                ->join('professions as p', 'p.profession_id', '=', 'c.profession_id')
                ->orderBy('p.title')->orderBy('c.sort_order')
                ->get(['p.title as profession', 'c.competency_code', 'c.title as competency'])
                ->map(fn ($r) => (array) $r + ['source_title' => null, 'source_url' => null])
                ->all();
        }
    }
}
