<?php
// V3.0.0 M0 — service skoring: port dari includes/assessment.php V2.6.6
// Logika terverifikasi QA: equal-competency weighting + ambang internal (belum tervalidasi psikometrik)

namespace App\Services;

use InvalidArgumentException;

class AssessmentService
{
    /**
     * Skor akhir = rata-rata tiga persentase kompetensi dengan bobot setara.
     * Identik dengan ass_calculate_equal_competency_score() V2.6.6.
     *
     * @param array<string, array{earned: float|int, max: float|int}> $stats
     */
    public static function finalScore(array $stats): float
    {
        if (count($stats) !== 3) {
            throw new InvalidArgumentException('Struktur kompetensi tidak lengkap.');
        }
        $sum = 0.0;
        foreach ($stats as $code => $s) {
            if ($s['max'] <= 0) {
                throw new InvalidArgumentException('Bobot soal tidak valid.');
            }
            $sum += 100 * $s['earned'] / $s['max'];
        }
        return $sum / 3;
    }

    /**
     * Kategori rekomendasi — ambang INTERNAL, belum tervalidasi psikometrik.
     * Identik dengan ass_recommendation_type() V2.6.6.
     */
    public static function recommendationType(float $percent): string
    {
        return match (true) {
            $percent < 60  => 'dasar',
            $percent < 80  => 'penguatan',
            default        => 'lanjutan',
        };
    }

    /**
     * Acak posisi opsi jawaban A–D per percobaan ujian dan petakan ulang huruf kunci jawabannya.
     *
     * @param array{A: string, B: string, C: string, D: string} $options
     * @return array{option_a: string, option_b: string, option_c: string, option_d: string, correct_option: string}
     */
    public static function shuffleOptions(array $options, string $correctOption): array
    {
        $correctOption = strtoupper(trim($correctOption));
        $sourceKeys = ['A', 'B', 'C', 'D'];
        if (! in_array($correctOption, $sourceKeys, true)) {
            throw new InvalidArgumentException('Kunci jawaban tidak valid.');
        }

        $shuffledKeys = $sourceKeys;
        shuffle($shuffledKeys);

        $slots = ['A', 'B', 'C', 'D'];
        $mapped = [];
        $newCorrect = 'A';

        foreach ($slots as $idx => $slot) {
            $origKey = $shuffledKeys[$idx];
            $mapped['option_' . strtolower($slot)] = (string) ($options[$origKey] ?? '');
            if ($origKey === $correctOption) {
                $newCorrect = $slot;
            }
        }

        $mapped['correct_option'] = $newCorrect;

        return $mapped;
    }
}
