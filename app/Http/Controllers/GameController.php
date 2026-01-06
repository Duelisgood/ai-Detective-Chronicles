<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Player;
use App\Models\GameTurn;
use App\Models\PlayerVote;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    // --- LOBBY LOGIC ---

    public function createRoom(Request $request)
    {
        $code = strtoupper(Str::random(4)); // Generate kode unik 4 huruf
        
        $room = Room::create([
            'code' => $code,
            'theme' => $request->theme ?? 'Cyberpunk Tokyo', // Default theme
            'status' => 'waiting',
            'health' => 100 // Default health
        ]);

        // Host otomatis jadi player pertama
        $player = Player::create([
            'room_id' => $room->id,
            'name' => $request->nickname, // Ini akan berisi Nama Tim (input dari Host)
            'is_host' => true
        ]);

        return response()->json([
            'room_code' => $code,
            'player_id' => $player->id,
            'is_host' => true
        ]);
    }

    public function joinRoom(Request $request)
    {
        $room = Room::where('code', strtoupper($request->code))->first();

        if (!$room || $room->status !== 'waiting') {
            return response()->json(['error' => 'Room not found or game started'], 404);
        }

        $player = Player::create([
            'room_id' => $room->id,
            'name' => $request->nickname,
            'is_host' => false
        ]);

        return response()->json([
            'room_code' => $room->code,
            'player_id' => $player->id,
            'is_host' => false
        ]);
    }

    // --- GAMEPLAY LOGIC ---

    public function startGame(Request $request)
    {
        $room = Room::where('code', $request->code)->first();
        
        // Update status room
        $room->update(['status' => 'playing', 'current_turn' => 1]);

        // Generate Babak 1 via AI
        $this->generateNextTurn($room);

        return response()->json(['status' => 'started']);
    }

    public function getGameState($code, $playerId)
    {
        $room = Room::where('code', $code)->first();
        
        // Ambil data babak terakhir
        $currentTurn = GameTurn::where('room_id', $room->id)
                        ->orderBy('turn_number', 'desc')
                        ->first();

        // Cek apakah player ini sudah vote di babak ini?
        $hasVoted = false;
        if ($currentTurn) {
            $hasVoted = PlayerVote::where('game_turn_id', $currentTurn->id)
                        ->where('player_id', $playerId)
                        ->exists();
        }

        return response()->json([
            'status' => $room->status,
            'health' => $room->health,
            'players' => $room->players, // List semua pemain
            'current_turn' => $currentTurn, // Data cerita & opsi
            'has_voted' => $hasVoted
        ]);
    }

    public function submitVote(Request $request)
    {
        // Simpan vote pemain
        PlayerVote::create([
            'game_turn_id' => $request->turn_id,
            'player_id' => $request->player_id,
            'choice' => $request->choice
        ]);

        return response()->json(['status' => 'voted']);
    }

    public function processNextTurn(Request $request)
    {
        // Fungsi ini dipanggil Host saat timer habis atau Force Next
        $room = Room::where('code', $request->code)->first();
        $lastTurn = GameTurn::where('room_id', $room->id)->latest()->first();

        // 1. Hitung Voting Terbanyak
        $voteCounts = PlayerVote::where('game_turn_id', $lastTurn->id)
                        ->select('choice', DB::raw('count(*) as total'))
                        ->groupBy('choice')
                        ->orderByDesc('total')
                        ->first();
        
        $majorityChoice = $voteCounts->choice ?? 'A'; // Default A jika tidak ada yg vote

        // 2. Simpan Keputusan Mayoritas
        $lastTurn->update(['majority_choice' => $majorityChoice]);

        // 3. Generate Babak Selanjutnya (AI akan baca majority_choice ini)
        $room->increment('current_turn');
        $this->generateNextTurn($room);

        return response()->json(['status' => 'next_turn_ready']);
    }

    // --- PRIVATE HELPER ---

    private function generateNextTurn($room)
    {
        // 1. Ambil history
        $history = GameTurn::where('room_id', $room->id)
                    ->whereNotNull('majority_choice')
                    ->orderBy('turn_number', 'asc')
                    ->get()
                    ->map(function($turn) {
                        return [
                            'story_json' => json_encode($turn->story_data),
                            'choice' => $turn->majority_choice
                        ];
                    });

        // 2. Panggil AI Service
        $aiService = new AiService();
        $storyJson = $aiService->generateStory($room->theme, $history);
        $storyData = json_decode($storyJson, true);

        // --- UPDATE LOGIKA KESEHATAN DAN GAME OVER ---
        
        // A. Proses Damage
        $damage = $storyData['damage'] ?? 0;
        if ($damage > 0) {
            $room->decrement('health', $damage);
            $room->refresh(); // Ambil data health terbaru
        }

        // B. Cek Kondisi Selesai (Menang ATAU Kalah)
        $isGameOver = false;

        // Cek 1: Apakah AI bilang sudah selesai/solved?
        if (($storyData['is_solved'] ?? false) || ($storyData['game_over'] ?? false)) {
            $isGameOver = true;
        }

        // Cek 2: Apakah Health habis?
        if ($room->health <= 0) {
            $isGameOver = true;
            // Tambahkan teks kekalahan jika belum ada
            $storyData['story_text'] .= "\n\n[TIM GAGAL] Kondisi tim kritis. Investigasi dihentikan paksa.";
            $storyData['game_over'] = true;
            $storyData['is_solved'] = false; // Pastikan status solved false
        }

        // C. Jika Game Over, Update Status Room
        if ($isGameOver) {
            $room->update(['status' => 'finished']);
            $storyData['options'] = []; // Kosongkan opsi agar player tidak bisa vote lagi
        }

        // 3. Simpan Babak Baru ke Database
        GameTurn::create([
            'room_id' => $room->id,
            'turn_number' => $room->current_turn,
            'story_data' => $storyData 
        ]);
    }

    public function showGameOver($code)
    {
        $room = Room::where('code', $code)->firstOrFail();
        
        // Ambil babak terakhir untuk mendapatkan cerita ending dari AI
        $lastTurn = GameTurn::where('room_id', $room->id)->latest()->first();
        $storyData = $lastTurn ? $lastTurn->story_data : [];

        // Ambil nama host sebagai nama tim
        $host = Player::where('room_id', $room->id)->where('is_host', true)->first();

        // Siapkan statistik untuk ditampilkan di Blade
        $stats = [
            'final_health' => $room->health,
            'total_turns' => $room->current_turn,
            'status' => ($storyData['is_solved'] ?? false) ? 'WON' : 'LOST'
        ];

        return view('game.gameover', [
            'isSolved' => $storyData['is_solved'] ?? false,
            'finalStory' => $storyData['story_text'] ?? 'Data cerita tidak ditemukan...',
            'teamName' => $host ? $host->name : 'Unknown Team',
            'roomCode' => $code,
            'stats' => $stats // Kirim variabel stats ke View
        ]);
    }
}