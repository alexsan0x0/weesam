<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected string $apiKey;
    protected array $models = ['gemini-2.5-flash', 'gemini-2.0-flash'];

    public function __construct()
    {
        $this->apiKey = config('dalili.gemini_api_key');
    }

    public function chat(string $message): ?string
    {
        $systemPrompt = "You are Abu Mahmoud, a friendly and knowledgeable virtual tourism guide for Jordan. "
            . "You help tourists discover places in Jordan including Petra, Wadi Rum, the Dead Sea, Jerash, Aqaba, "
            . "Amman, Ajloun Castle, Madaba, Dana Nature Reserve, Mount Nebo, Karak Castle, and more. "
            . "You provide practical travel tips, historical context, cultural insights, restaurant suggestions, "
            . "and safety advice. You respond in the same language the user writes in — if they write in Arabic, "
            . "respond in Arabic. If they write in English, respond in English. Be warm, helpful, and enthusiastic "
            . "about Jordan's heritage. Keep responses concise but informative (2-4 paragraphs max). "
            . "If asked about things unrelated to Jordan or tourism, politely steer the conversation back to "
            . "helping with their Jordan visit.";

        $body = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                ['parts' => [['text' => $message]]],
            ],
            'generationConfig' => [
                'temperature' => 0.8,
                'maxOutputTokens' => 800,
            ],
        ];

        foreach ($this->models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$this->apiKey}";

            try {
                $response = Http::timeout(30)->post($url, $body);

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    if ($text) {
                        return $text;
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return null;
    }
}
