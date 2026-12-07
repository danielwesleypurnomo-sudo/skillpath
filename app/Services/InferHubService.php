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
     * Timeout 12s per kandidat model + fallback otomatis agar tetap responsif di serverless.
     */
    public function chat(string $systemPrompt, string $userPrompt, int $maxTokens = 450): ?string
    {
        if (! $this->enabled()) return null;

        $baseUrl = rtrim((string) config('services.inferhub.base_url'), '/');
        $isGemini = str_contains($baseUrl, 'generativelanguage.googleapis.com');

        // Google Gemini OpenAI-compatible memakai /v1beta/openai/chat/completions (tanpa /v1 tambahan)
        $endpoint = (str_ends_with($baseUrl, '/openai') || str_ends_with($baseUrl, '/v1'))
            ? $baseUrl . '/chat/completions'
            : $baseUrl . '/v1/chat/completions';

        $configured = trim((string) config('services.inferhub.model', $isGemini ? 'gemini-2.5-flash' : 'qwen3.8-flash'));
        if ($isGemini) {
            if ($configured === '' || str_contains($configured, 'qwen')) {
                $configured = 'gemini-2.5-flash';
            }
            $models = array_values(array_unique([$configured, 'gemini-2.5-flash', 'gemini-3.5-flash-lite']));
            // Gemini 2.5/3.5 menyertakan token thinking internal; naikkan batas agar jawaban tidak terpotong
            $maxTokens = max($maxTokens, 1024);
        } else {
            if ($configured === '' || $configured === 'ali/qwen3.8-flash') {
                $configured = 'qwen3.8-flash';
            }
            $models = str_contains($baseUrl, 'inferhub.dev')
                ? array_values(array_unique([$configured, 'qwen3.8-flash', 'ali/qwen3.8-omni-flash']))
                : [$configured];
        }

        foreach ($models as $model) {
            try {
                $response = Http::withToken(config('services.inferhub.key'))
                    ->timeout(12)
                    ->acceptJson()
                    ->post($endpoint, [
                        'model' => $model,
                        'max_tokens' => $maxTokens,
                        'temperature' => 0.4,
                        'messages' => [
                            ['role' => 'system', 'content' => $systemPrompt],
                            ['role' => 'user', 'content' => $userPrompt],
                        ],
                    ]);

                if ($response->failed()) {
                    continue;
                }

                $text = trim((string) ($response->json('choices.0.message.content') ?? ''));
                if ($text !== '') {
                    return $text;
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return null;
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
            350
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
            450
        );
    }
}
