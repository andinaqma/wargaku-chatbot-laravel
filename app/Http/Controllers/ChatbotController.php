<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Penghubung widget chatbot ke layanan RAG (Python). Browser tidak pernah berbicara langsung
 * ke layanan itu: kunci internal dan alamat layanan hanya ada di server.
 */
class ChatbotController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        abort_unless(config('chatbot.enabled'), 404);

        $data = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:' . (int) config('chatbot.max_chars')],
        ]);

        try {
            $response = Http::withHeaders(['X-Internal-Key' => (string) config('chatbot.internal_key')])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout((int) config('chatbot.timeout'))
                ->post(config('chatbot.service_url') . '/v1/ask', [
                    'question' => trim($data['question']),
                    'session_id' => $request->session()->getId(),
                ]);
        } catch (ConnectionException $e) {
            // Isi pertanyaan sengaja tidak dicatat (bisa memuat data pribadi).
            Log::warning('chatbot: layanan tidak terjangkau');

            return $this->error('Layanan chatbot sedang tidak tersedia. Silakan coba lagi nanti.', 503);
        }

        if ($response->failed()) {
            Log::warning('chatbot: layanan membalas status ' . $response->status());
            $message = $response->status() === 503
                ? 'Basis pengetahuan chatbot belum siap.'
                : 'Chatbot sedang bermasalah. Silakan coba lagi nanti.';

            return $this->error($message, 503);
        }

        $json = (array) $response->json();

        $sources = [];
        foreach ((array) ($json['sources'] ?? []) as $source) {
            $url = (string) ($source['url'] ?? '');
            // Hanya tautan http(s) yang diteruskan ke browser.
            if (preg_match('#^https?://#i', $url) !== 1) {
                continue;
            }
            $sources[] = [
                'title' => mb_substr((string) ($source['title'] ?? $url), 0, 200),
                'url' => $url,
            ];
        }

        return response()->json([
            'answer' => (string) ($json['answer'] ?? ''),
            'refused' => (bool) ($json['refused'] ?? false),
            'sources' => $sources,
            'notice' => isset($json['notice']) ? (string) $json['notice'] : null,
            'request_id' => (string) ($json['request_id'] ?? ''),
        ]);
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json(['message' => $message], $status);
    }
}
