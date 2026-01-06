<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // database/migrations/xxxx_xx_xx_create_player_votes_table.php
    public function up(): void
    {
        Schema::create('player_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_turn_id')->constrained('game_turns')->onDelete('cascade');
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->string('choice'); // Pilihan: A, B, C, atau D
            $table->timestamps();
        });
    }
};
