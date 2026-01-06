<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = env('GROQ_API_KEY');
    }

   public function generateStory($theme, $history = [])
    {
        // Update Prompt: Tambahkan instruksi soal Health/Damage
        $systemPrompt = "Anda adalah Game Master 'Murder Mystery'. Tema: $theme. Bahasa: Indonesia.
        
        INSTRUKSI KHUSUS (SISTEM NYAWA):
        1. Anda harus menilai tindakan terakhir pemain.
        2. Jika tindakan mereka ceroboh, membuang waktu, atau berbahaya, berikan 'damage' (pengurangan nyawa) antara 10-30 poin.
        3. Jika tindakan mereka cerdas/aman, 'damage' adalah 0.
        4. Jika 'damage' diberikan, jelaskan dalam cerita kenapa mereka terluka/tertekan (misal: dimarahi atasan, diserang preman, atau kelelahan).
        
        INSTRUKSI KHUSUS (SISTEM NYAWA & GAME OVER):
        1. Jika tindakan ceroboh, kurangi nyawa (damage 10-30).
        2. JIKA NYAWA HABIS atau KASUS TERPECAHKAN: Set 'game_over': true.
        3. SAAT GAME OVER, isi 'story_text' dengan LAPORAN AKHIR KASUS:
           - Nasib Tim Detektif (Dipecat/Meninggal/Naik Pangkat).
           - Nasib Keluarga Korban (Mendapat keadilan/Depresi/Balas dendam).
           - Nasib Pelaku (Tertangkap/Kabur/Bunuh diri).
           - Gunakan bahasa yang dramatis dan emosional.

        Struktur JSON Output (Wajib Valid JSON):
        {
            \"story_text\": \"Narasi cerita (maks 500 char).\",
            \"clues\": [\"Petunjuk 1\", \"Petunjuk 2\"],
            \"damage\": 0,  <-- INI FIELD BARU (Integer 0-100)
            \"options\": [
                {\"id\": \"A\", \"text\": \"Pilihan A\"},
                {\"id\": \"B\", \"text\": \"Pilihan B\"},
                {\"id\": \"C\", \"text\": \"Pilihan C\"},
                {\"id\": \"D\", \"text\": \"Pilihan D\"}
            ],
            \"is_solved\": boolean,
            \"game_over\": boolean
        }";

        // 2. Susun Pesan
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];
        $recentHistory = array_slice($history, -5);

        foreach ($recentHistory as $turn) {
            $messages[] = ['role' => 'assistant', 'content' => $turn['story_json']];
            $messages[] = ['role' => 'user', 'content' => "Pemain memilih opsi: " . $turn['choice'] . ". Lanjutkan ceritanya."];
        }

        if (empty($history)) {
            $messages[] = ['role' => 'user', 'content' => "Mulai cerita pendahuluan kasus ini..."];
        }

        // 3. Request ke Groq API (DENGAN PERBAIKAN SSL)
        try {
            // PERBAIKAN: Menambahkan withOptions(['verify' => false])
            $response = Http::withOptions(['verify' => false]) 
                ->withToken($this->apiKey)
                ->post($this->baseUrl, [
                    'model' => 'llama-3.1-8b-instant',
                    'messages' => $messages,
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.7
                ]);

            if ($response->failed()) {
                // Log error detail agar bisa dicek di laravel.log
                Log::error("Groq API Error: " . $response->body());
                throw new \Exception("Respon API Gagal: " . $response->status());
            }

            return $response->json()['choices'][0]['message']['content'];

        } catch (\Exception $e) {
            // Log error sistem
            Log::error("System Error: " . $e->getMessage());
            
            // Fallback Response
            return json_encode([
                'story_text' => 'Koneksi ke Markas Detektif terputus (Cek Log untuk detail).',
                'clues' => [],
                'options' => [
                    ['id' => 'A', 'text' => 'Coba Lagi']
                ],
                'is_solved' => false,
                'game_over' => false
            ]);
        }
    }
}