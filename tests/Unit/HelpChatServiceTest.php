<?php

namespace Tests\Unit;

use App\Services\HelpChatService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HelpChatServiceTest extends TestCase
{
    public function test_chat_prompt_follows_the_latest_message_language_and_script(): void
    {
        config([
            'services.gemini.api_key' => 'test-key',
            'services.gemini.chat_models' => ['test-model'],
        ]);

        Http::fake([
            '*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [['text' => 'হ্যাঁ, আমি বাংলায় উত্তর দিতে পারি।']],
                    ],
                ]],
            ]),
        ]);

        $result = (new HelpChatService())->reply(null, [
            ['role' => 'user', 'content' => 'How can I earn XP?'],
            ['role' => 'assistant', 'content' => 'Complete quests to earn XP.'],
        ], 'তুমি কি বাংলায় উত্তর দিতে পারো?');

        $this->assertSame('হ্যাঁ, আমি বাংলায় উত্তর দিতে পারি।', $result['reply']);
        $this->assertSame('gemini', $result['mode']);

        Http::assertSent(function (Request $request): bool {
            $instruction = data_get($request->data(), 'systemInstruction.parts.0.text', '');
            $latestMessage = data_get($request->data(), 'contents.2.parts.0.text');

            return str_contains($instruction, 'latest student message')
                && str_contains($instruction, 'same language and writing system')
                && str_contains($instruction, 'romanised languages')
                && $latestMessage === 'তুমি কি বাংলায় উত্তর দিতে পারো?';
        });
    }
}
