<?php

namespace App\Services;

use OpenAI;

class OpenAIStreamService
{
    public function streamChat($prompt, $model)
    {
        $apiKey = env('GROQ_API_KEY', env('OPENAI_API_KEY'));
        $client = OpenAI::factory()
            ->withApiKey($apiKey)
            ->withBaseUri('https://api.groq.com/openai/v1')
            ->make();

        return $client->chat()->createStreamed([
            'model' => $model ?? 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);
    }

    public function streamChatWithMessages(array $messages, $model = null)
    {
        $apiKey = env('GROQ_API_KEY', env('OPENAI_API_KEY'));
        $client = OpenAI::factory()
            ->withApiKey($apiKey)
            ->withBaseUri('https://api.groq.com/openai/v1')
            ->make();

        return $client->chat()->createStreamed([
            'model' => $model ?? 'llama-3.3-70b-versatile',
            'messages' => $messages,
            'temperature' => 0.3,
        ]);
    }
}
