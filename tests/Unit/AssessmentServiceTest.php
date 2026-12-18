<?php
// V3.0.0 M0 — PHPUnit test porting dari test_scoring_cli.php V2.6.6 (26 assertion)
// Logika skoring V2.6.6: skor akhir = rata-rata tiga persentase kompetensi (bobot setara)
// Ambang kategori: < 60 dasar · 60–79.99 penguatan · ≥ 80 lanjutan

namespace Tests\Unit;

use App\Services\AssessmentService;
use PHPUnit\Framework\TestCase;

class AssessmentServiceTest extends TestCase
{
    public function test_menghitung_skor_akhir_rata_rata_bobot_setara(): void
    {
        // kasus V2.6.6: nilai 40/50/75 -> 55
        $score = AssessmentService::finalScore([
            'DA01' => ['earned' => 40, 'max' => 100],
            'DA02' => ['earned' => 50, 'max' => 100],
            'DA03' => ['earned' => 75, 'max' => 100],
        ]);
        $this->assertEqualsWithDelta(55.0, round($score, 2), 0.001);
    }

    public function test_menormalisasi_kompetensi_bobot_berbeda(): void
    {
        // fixture Raka (V2.6.6): 19/21, 14/22, 8/22 -> 63.49
        $score = AssessmentService::finalScore([
            'DA01' => ['earned' => 19, 'max' => 21],
            'DA02' => ['earned' => 14, 'max' => 22],
            'DA03' => ['earned' => 8,  'max' => 22],
        ]);
        $this->assertEqualsWithDelta(63.49, round($score, 2), 0.001);
    }

    public function test_batas_skor_nol(): void
    {
        $score = AssessmentService::finalScore([
            'DA01' => ['earned' => 0, 'max' => 10],
            'DA02' => ['earned' => 0, 'max' => 10],
            'DA03' => ['earned' => 0, 'max' => 10],
        ]);
        $this->assertSame(0.0, $score);
    }

    public function test_batas_skor_seratus(): void
    {
        $score = AssessmentService::finalScore([
            'DA01' => ['earned' => 65, 'max' => 65],
            'DA02' => ['earned' => 22, 'max' => 22],
            'DA03' => ['earned' => 22, 'max' => 22],
        ]);
        $this->assertSame(100.0, $score);
    }

    public function test_ambang_59_99_dasar(): void
    {
        $this->assertSame('dasar', AssessmentService::recommendationType(59.99));
    }

    public function test_ambang_60_penguatan(): void
    {
        $this->assertSame('penguatan', AssessmentService::recommendationType(60));
    }

    public function test_ambang_79_99_penguatan(): void
    {
        $this->assertSame('penguatan', AssessmentService::recommendationType(79.99));
    }

    public function test_ambang_80_lanjutan(): void
    {
        $this->assertSame('lanjutan', AssessmentService::recommendationType(80));
    }

    public function test_struktur_kompetensi_tidak_lengkap_ditolak(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        AssessmentService::finalScore([
            'DA01' => ['earned' => 10, 'max' => 10],
            'DA02' => ['earned' => 10, 'max' => 10],
        ]);
    }

    public function test_bobot_maksimum_nol_ditolak(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        AssessmentService::finalScore([
            'DA01' => ['earned' => 10, 'max' => 0],
            'DA02' => ['earned' => 10, 'max' => 10],
            'DA03' => ['earned' => 10, 'max' => 10],
        ]);
    }

    public function test_acak_opsi_menjaga_kelengkapan_dan_kunci_jawaban(): void
    {
        $options = [
            'A' => 'Teks opsi A',
            'B' => 'Teks opsi B',
            'C' => 'Teks opsi C (Benar)',
            'D' => 'Teks opsi D',
        ];

        $positionsSeen = [];
        for ($i = 0; $i < 25; $i++) {
            $res = AssessmentService::shuffleOptions($options, 'C');
            $values = [$res['option_a'], $res['option_b'], $res['option_c'], $res['option_d']];
            sort($values);
            $expected = array_values($options);
            sort($expected);
            $this->assertSame($expected, $values);

            $correctKey = 'option_' . strtolower($res['correct_option']);
            $this->assertSame('Teks opsi C (Benar)', $res[$correctKey]);
            $positionsSeen[$res['correct_option']] = true;
        }

        // Dalam 25 percobaan acak, kunci jawaban tidak terkunci di 1 huruf saja
        $this->assertGreaterThan(1, count($positionsSeen));
    }

    public function test_acak_opsi_menolak_kunci_tidak_valid(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        AssessmentService::shuffleOptions(['A' => '1', 'B' => '2', 'C' => '3', 'D' => '4'], 'E');
    }
}
