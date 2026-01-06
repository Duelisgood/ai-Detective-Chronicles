<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   // database/migrations/xxxx_xx_xx_create_rooms_table.php
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Kode unik (misal: A1B2)
            $table->string('theme'); // Tema kasus (misal: "Cyberpunk Tokyo")
            $table->string('status')->default('waiting'); // waiting, playing, finished
            $table->integer('current_turn')->default(0); // Menghitung babak ke berapa
            $table->integer('health')->default(100);
            $table->timestamps();
        });
    }
};
