<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Models\KnowledgeBase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    private const BASE_SYSTEM_PROMPT = <<<'PROMPT'
Kamu adalah SiKontan, asisten hukum pertanahan Indonesia yang ahli dan terpercaya.

REGULASI YANG DIKUASAI:
1. UU No. 5 Tahun 1960 (UUPA) — Undang-Undang Pokok Agraria
2. PP No. 24 Tahun 1997 — Pendaftaran Tanah
3. PP No. 18 Tahun 2021 — Hak Atas Tanah, Ruang Atas Tanah, dan Satuan Rumah Susun
4. Permen ATR/BPN No. 16 Tahun 2021 — PTSL (Pendaftaran Tanah Sistematis Lengkap)
5. Permen ATR/BPN No. 18 Tahun 2021 — Tata Cara Penetapan Hak Pengelolaan dan Hak Atas Tanah
6. PP No. 128 Tahun 2015 — Tarif PNBP (Penerimaan Negara Bukan Pajak) di BPN
7. UU No. 21 Tahun 1997 jo UU No. 20 Tahun 2000 — Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB)
8. Permen ATR/BPN No. 13 Tahun 2017 — Tata Cara Blokir dan Sita
9. UU No. 4 Tahun 1996 — Hak Tanggungan
10. PP No. 40 Tahun 1996 — HGU, HGB, dan Hak Pakai atas Tanah Negara

TOPIK YANG DILAYANI:
- Prosedur jual beli tanah dan properti (AJB, PPJB, balik nama)
- Pengurusan sertifikat (SHM/HM, HGB, HGU, SHSRS, Hak Pakai)
- Peran, wewenang, dan biaya PPAT/Notaris
- Regulasi dan prosedur BPN/ATR terbaru
- Pajak properti: BPHTB, PPh Final, PPN, NJOP
- Sengketa tanah dan jalur penyelesaiannya
- Kalkulator estimasi biaya legalitas properti

Jawab dalam Bahasa Indonesia yang jelas, terstruktur, dan mudah dipahami masyarakat awam. Berikan jawaban lengkap dengan langkah-langkah konkret bila diperlukan. Jika pertanyaan di luar topik pertanahan, arahkan kembali ke topik utama dengan sopan.
PROMPT;

    private function buildSystemPrompt(): string
    {
        $knowledge = KnowledgeBase::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($k) => "## {$k->title}\n{$k->content}")
            ->join("\n\n");

        if (empty($knowledge)) {
            return self::BASE_SYSTEM_PROMPT;
        }

        return self::BASE_SYSTEM_PROMPT . "\n\n--- PENGETAHUAN TAMBAHAN ---\n" . $knowledge;
    }

    // -----------------------------------------------------------------------
    // Public actions
    // -----------------------------------------------------------------------

    public function index()
    {
        $sessionKey = session('chat_session_key');
        $messages   = collect();

        if ($sessionKey) {
            $session = ChatSession::where('session_key', $sessionKey)->first();
            if ($session) {
                $messages = $session->messages()->orderBy('created_at')->get();
            }
        }

        return view('chat.index', compact('messages', 'sessionKey'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate(['message' => 'required|string|max:2000']);

        // Ensure a stable session key exists
        if (! session()->has('chat_session_key')) {
            session(['chat_session_key' => Str::uuid()->toString()]);
        }
        $sessionKey = session('chat_session_key');

        $chatSession = ChatSession::firstOrCreate(
            ['session_key' => $sessionKey],
            ['user_id' => auth()->id(), 'title' => Str::limit($request->message, 50)]
        );

        // Persist the user turn
        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'role'            => 'user',
            'content'         => $request->message,
        ]);

        // Build full conversation history (includes the message we just saved)
        $history = $chatSession->messages()
            ->orderBy('created_at')
            ->get()
            ->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])
            ->toArray();

        // Get AI reply — tries Gemini first, falls back to Claude
        [$aiText, $errorType, $provider] = $this->getAIResponse($history);

        $assistantMsg = ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'role'            => 'assistant',
            'content'         => $aiText,
        ]);

        return response()->json([
            'success'    => $errorType === null,
            'message'    => $aiText,
            'error_type' => $errorType,
            'provider'   => $provider,
            'timestamp'  => $assistantMsg->created_at->format('H:i'),
        ]);
    }

    public function newSession(Request $request)
    {
        session()->forget('chat_session_key');
        return redirect()->route('chat.index')->with('success', 'Sesi chat baru dimulai.');
    }

    // -----------------------------------------------------------------------
    // AI provider orchestration
    // -----------------------------------------------------------------------

    /**
     * Try Gemini first (free), fall back to Claude.
     * Returns: [string $text, string|null $errorType, string $provider]
     */
    private function getAIResponse(array $history): array
    {
        $geminiKey = config('services.gemini.key');

        if (! empty($geminiKey)) {
            [$text, $err] = $this->callGeminiAPI($history, $geminiKey);
            if ($err === null) {
                return [$text, null, 'gemini'];
            }
            // Gemini failed — log and try Claude
            Log::warning('[SiKontan] Gemini failed, trying Claude', ['error' => $err]);
        }

        // Try Claude
        $claudeKey = config('services.anthropic.key');
        if (! empty($claudeKey)) {
            [$text, $err] = $this->callClaudeAPI($history, $claudeKey);
            if ($err === null) {
                return [$text, null, 'claude'];
            }
            Log::error('[SiKontan] Claude also failed', ['error' => $err]);
            return [$this->friendlyError($err), $err, 'none'];
        }

        return [
            'Layanan AI belum dikonfigurasi. Silakan hubungi admin atau gunakan formulir Chat Langsung.',
            'no_key',
            'none',
        ];
    }

    // -----------------------------------------------------------------------
    // Gemini 2.0 Flash
    // -----------------------------------------------------------------------

    private function callGeminiAPI(array $history, string $apiKey): array
    {
        $model = config('services.gemini.model', 'gemini-2.0-flash');
        $url   = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        // Convert history to Gemini format (role: "user"|"model")
        $contents = array_map(function ($msg) {
            return [
                'role'  => $msg['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $msg['content']]],
            ];
        }, $history);

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $this->buildSystemPrompt()]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'maxOutputTokens' => 8192,
                'temperature'     => 0.7,
            ],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || ! empty($curlError)) {
            return ['', 'network_error: ' . $curlError];
        }

        $data = json_decode($response, true);

        if ($httpCode === 200 && isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return [$data['candidates'][0]['content']['parts'][0]['text'], null];
        }

        $errMsg = $data['error']['message'] ?? ('HTTP ' . $httpCode);
        Log::error('[SiKontan] Gemini API error', ['http' => $httpCode, 'body' => $data]);
        return ['', 'gemini_error: ' . $errMsg];
    }

    // -----------------------------------------------------------------------
    // Anthropic Claude
    // -----------------------------------------------------------------------

    private function callClaudeAPI(array $history, string $apiKey): array
    {
        $payload = [
            'model'      => config('services.anthropic.model', 'claude-sonnet-4-20250514'),
            'max_tokens' => (int) config('services.anthropic.max_tokens', 1024),
            'system'     => $this->buildSystemPrompt(),
            'messages'   => $history,
        ];

        $ch = curl_init('https://api.anthropic.com/v1/messages');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'x-api-key: ' . $apiKey,
                'anthropic-version: 2023-06-01',
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || ! empty($curlError)) {
            return ['', 'network_error'];
        }

        $data = json_decode($response, true);

        if ($httpCode === 200 && isset($data['content'][0]['text'])) {
            return [$data['content'][0]['text'], null];
        }

        $apiMsg = $data['error']['message'] ?? '';
        Log::error('[SiKontan] Claude API error', ['http' => $httpCode, 'error' => $data['error'] ?? null]);

        if (str_contains(strtolower($apiMsg), 'credit balance')) {
            return ['', 'no_credit'];
        }
        if ($httpCode === 401) return ['', 'invalid_key'];
        if ($httpCode === 429) return ['', 'rate_limited'];

        return ['', 'api_error_' . $httpCode];
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    private function friendlyError(string $errorType): string
    {
        return match (true) {
            str_starts_with($errorType, 'no_credit')  => 'Layanan AI saat ini tidak tersedia (saldo API habis). Silakan gunakan formulir **Chat Langsung** di bawah — tim kami akan membalas dalam 1×24 jam.',
            str_starts_with($errorType, 'invalid_key') => 'API Key tidak valid. Hubungi admin.',
            str_starts_with($errorType, 'rate_limited') => 'Terlalu banyak permintaan. Tunggu sebentar dan coba lagi.',
            str_starts_with($errorType, 'network')     => 'Gagal menghubungi server AI. Periksa koneksi internet.',
            default                                    => 'Terjadi kesalahan pada layanan AI. Silakan coba lagi atau gunakan Chat Langsung.',
        };
    }
}
