<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        if (!config('chat.enabled')) {
            return response()->json(['error' => 'AI assistant tidak aktif'], 503);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');

        $history = session()->get('ai_history', []);

        $messages = $this->buildMessages($history, $userMessage);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('chat.api_key'),
                'Content-Type' => 'application/json',
            ])->timeout(30)->post(config('chat.endpoint'), [
                'model' => config('chat.model'),
                'messages' => $messages,
                'max_tokens' => config('chat.max_tokens'),
                'temperature' => config('chat.temperature'),
            ]);

            if (!$response->successful()) {
                Log::error('AI API error: ' . $response->body());
                return response()->json(['error' => 'Gagal menghubungi AI assistant'], 500);
            }

            $data = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? 'Maaf, tidak ada respon.';

            $history[] = ['role' => 'user', 'content' => $userMessage];
            $history[] = ['role' => 'assistant', 'content' => $reply];

            $max = config('chat.max_history');
            if (count($history) > $max * 2) {
                $history = array_slice($history, -$max * 2);
            }

            session()->put('ai_history', $history);

            return response()->json(['reply' => $reply]);
        } catch (\Exception $e) {
            Log::error('AI API exception: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan koneksi'], 500);
        }
    }

    public function reset()
    {
        session()->forget('ai_history');
        return response()->json(['ok' => true]);
    }

    private function buildMessages(array $history, string $userMessage): array
    {
        $systemPrompt = view('partials.ai-prompt')->render();

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($history as $msg) {
            $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
        }

        $messages[] = ['role' => 'user', 'content' => $userMessage];

        return $messages;
    }
}
