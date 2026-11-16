<?php
// V3.1 — InferHubService: klien AI sederhana via API [OI]-compatible InferHub
// Fitur: rekomendasi belajar berbasis skor kompetensi + Q&A kontekstual materi
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class InferHubService
{
    public function enabled(): bool
    {
        return (bool) config('services.inferhub.key');
    }

    /**
     * Chat completion satu-turn. Return string jawaban, atau null bila gagal/backup.
     * Timeout 20s — fitur AI boleh gagal tanpa mematahkan alur utama.
     */
    public function chat(string $systemPrompt, string $userPrompt, int $maxTokens = 400): ?string
    {
        if (! $this->enabled()) return null;

        try {
            $response = Http::withToken(config('services.inferhub.key'))
                ->timeout(20)
                ->acceptJson()
                ->post(rtrim(config('services.inferhub.base_url'), '/') . '/v1/chat/completions', [
                    'model' => config('services.inferhub.model'),
                    'max_tokens' => $maxTokens,
                    'temperature' => 0.4,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ]);

            if ($response->failed()) return null;

            return trim($response->json('choices.0.message.content') ?? '') ?: null;
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }

    /**
     * Rekomendasi belajar personal dari skor kompetensi hasil asesmen.
     * Input: profesi + array [code => ['title'=>..., 'percent'=>...]]
     * Output: teks 2-3 kalimat, atau null (UI fallback ke teks statis).
     */
    public function studyAdvice(string $profession, array $competencyScores): ?string
    {
        $list = collect($competencyScores)
            ->map(fn ($c, $code) => "- {$code} {$c['title']}: {$c['percent']}%")
            ->implode("\n");

        return $this->chat(
            'Kamu mentor belajar SkillPath. Bahasa Indonesia santai, maksimal 3 kalimat, tanpa bullet. '
            . 'Berdasarkan skor kompetensi di bawah, sebutkan kompetensi terlemah dan satu saran latihan konkret. '
            . 'Jangan mengklaim sertifikasi IBM. Jika skor semua bagus, puji dan sarankan Tes Ulang.',
            "Profesi: {$profession}\nSkor kompetensi:\n{$list}",
            250
        );
    }

    /**
     * Q&A kontekstual materi: jawab pertanyaan user berdasarkan isi materi lesson.
     * Output: teks singkat, atau null.
     */
    public function lessonTutor(string $lessonTitle, string $lessonContent, string $question): ?string
    {
        return $this->chat(
            'Kamu tutor SkillPath. Bahasa Indonesia santai, maksimal 5 kalimat. Jawab HANYA berdasarkan '
            . 'materi yang diberikan; jika di luar materi, arahkan kembali ke materi. Jangan mengklaim sertifikasi IBM.',
            "Materi: {$lessonTitle}\nIsi:\n" . mb_substr($lessonContent, 0, 3000) . "\n\nPertanyaan: {$question}",
            300
        );
    }
}
