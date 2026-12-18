<?php
// Klien Pathy AI generik (OpenAI-compatible Chat Completions API)
// Mendukung Google Gemini API (Google AI Studio) maupun penyedia OpenAI-compatible lain via .env:
// AI_API_KEY, AI_BASE_URL, AI_MODEL, AI_FALLBACK_MODEL
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class AiTutorService
{
    private function apiKey(): string
    {
        return trim((string) config('services.ai.key', ''));
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.ai.base_url', 'https://generativelanguage.googleapis.com/v1beta/openai'), '/');
    }

    public function enabled(): bool
    {
        return $this->apiKey() !== '';
    }

    /**
     * Chat completion satu-turn. Mengembalikan teks jawaban atau null bila gagal.
     */
    public function chat(string $systemPrompt, string $userPrompt, int $maxTokens = 450): ?string
    {
        if (! $this->enabled()) {
            return null;
        }

        $baseUrl = $this->baseUrl();
        $isGemini = str_contains($baseUrl, 'generativelanguage.googleapis.com');

        // Google Gemini OpenAI-compatible memakai /v1beta/openai/chat/completions (tanpa /v1 tambahan)
        $endpoint = (str_ends_with($baseUrl, '/openai') || str_ends_with($baseUrl, '/v1'))
            ? $baseUrl . '/chat/completions'
            : $baseUrl . '/v1/chat/completions';

        $primaryModel = trim((string) config('services.ai.model', 'gemini-3.5-flash-lite'));
        $fallbackModel = trim((string) config('services.ai.fallback_model', $isGemini ? 'gemini-2.5-flash' : ''));

        $models = array_values(array_unique(array_filter([$primaryModel, $fallbackModel])));
        if ($models === []) {
            $models = ['gemini-3.5-flash-lite', 'gemini-2.5-flash'];
        }

        if ($isGemini) {
            $maxTokens = max($maxTokens, 512);
        }

        foreach ($models as $model) {
            try {
                $payload = [
                    'model' => $model,
                    'max_tokens' => $maxTokens,
                    'temperature' => 0.4,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ];

                // Matikan internal thinking pada Gemini 2.5/3.5 agar respon chat singkat jauh lebih cepat
                if ($isGemini && (str_starts_with($model, 'gemini-2.5') || str_starts_with($model, 'gemini-3.'))) {
                    $payload['reasoning_effort'] = 'none';
                }

                $response = Http::withToken($this->apiKey())
                    ->timeout(12)
                    ->acceptJson()
                    ->post($endpoint, $payload);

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
     * Output: teks 2-3 kalimat, atau null (UI fallback aman).
     */
    public function studyAdvice(string $profession, array $competencyScores): ?string
    {
        $list = collect($competencyScores)
            ->map(fn ($c, $code) => "- {$code} {$c['title']}: {$c['percent']}%")
            ->implode("\n");

        return $this->chat(
            'Kamu mentor belajar SkillPath. Bahasa Indonesia santai, maksimal 3 kalimat, tanpa bullet. '
            . 'Berdasarkan skor kompetensi di bawah, sebutkan kompetensi terlemah dan satu saran latihan konkret. '
            . 'Jangan mengklaim sertifikasi resmi atau afiliasi pihak ketiga. Jika skor semua bagus, puji dan sarankan Tes Ulang.',
            "Profesi: {$profession}\nSkor kompetensi:\n{$list}",
            350
        );
    }

    /**
     * Q&A kontekstual materi: jawab pertanyaan user berdasarkan isi materi lesson aktif.
     */
    public function lessonTutor(string $lessonTitle, string $lessonContent, string $question): ?string
    {
        return $this->chat(
            'Kamu tutor SkillPath. Bahasa Indonesia santai, maksimal 5 kalimat. Jawab HANYA berdasarkan '
            . 'materi yang diberikan; jika di luar materi, arahkan kembali ke materi. Jangan mengklaim sertifikasi resmi atau afiliasi pihak ketiga.',
            "Materi: {$lessonTitle}\nIsi:\n" . mb_substr($lessonContent, 0, 3000) . "\n\nPertanyaan: {$question}",
            450
        );
    }
}
