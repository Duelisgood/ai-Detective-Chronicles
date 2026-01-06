<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // database/migrations/xxxx_xx_xx_create_game_turns_table.php
    public function up(): void
    {
        Schema::create('game_turns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->integer('turn_number');
            
            // Kolom JSON untuk menyimpan output kompleks dari AI (Cerita, Opsi A/B/C/D, Clue)
            // Ini sesuai dengan spesifikasi fleksibilitas narasi
            $table->json('story_data'); 
            
            // Menyimpan keputusan mayoritas tim (misal: "A") setelah voting selesai
            $table->string('majority_choice')->nullable(); 
            
            $table->timestamps();
        });
    }
};
