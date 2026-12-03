<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'chatbot.enabled' => true,
            'chatbot.service_url' => 'http://bot.test',
            'chatbot.internal_key' => 'rahasia',
            'chatbot.max_chars' => 500,
        ]);
    }

    public function test_returns_404_when_disabled(): void
    {
        config(['chatbot.enabled' => false]);
        $this->postJson('/chatbot/ask', ['question' => 'halo'])->assertNotFound();
    }

    public function test_validates_question(): void
    {
        Http::fake();
        $this->postJson('/chatbot/ask', [])->assertStatus(422);
        $this->postJson('/chatbot/ask', ['question' => str_repeat('a', 501)])->assertStatus(422);
        Http::assertNothingSent();
    }

    public function test_forwards_question_with_internal_key_and_filters_unsafe_urls(): void
    {
        Http::fake([
            'bot.test/v1/ask' => Http::response([
                'answer' => 'Kuota 370 orang.',
                'refused' => false,
                'sources' => [
                    ['title' => 'Generasi Emas', 'url' => 'https://dispendik.surabaya.go.id/genmas', 'aplikasi' => 'Generasi Emas'],
                    ['title' => 'jahat', 'url' => 'javascript:alert(1)', 'aplikasi' => 'x'],
                ],
                'notice' => null,
                'request_id' => 'abc123',
            ], 200),
        ]);

        $res = $this->postJson('/chatbot/ask', ['question' => 'Berapa kuota beasiswa SD 3 juz?']);

        $res->assertOk()
            ->assertJsonPath('answer', 'Kuota 370 orang.')
            ->assertJsonPath('refused', false)
            ->assertJsonCount(1, 'sources')
            ->assertJsonPath('sources.0.url', 'https://dispendik.surabaya.go.id/genmas');

        Http::assertSent(function (Request $request) {
            return $request->url() === 'http://bot.test/v1/ask'
                && $request->hasHeader('X-Internal-Key', 'rahasia')
                && $request['question'] === 'Berapa kuota beasiswa SD 3 juz?'
                && ! empty($request['session_id']);
        });
    }

    public function test_service_error_gives_503_without_leaking_details(): void
    {
        Http::fake(['bot.test/*' => Http::response(['detail' => 'Traceback rahasia'], 502)]);

        $res = $this->postJson('/chatbot/ask', ['question' => 'halo apa kabar']);

        $res->assertStatus(503);
        $this->assertStringNotContainsString('Traceback', $res->getContent());
    }
}
