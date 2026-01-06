<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
    
    // Mengizinkan kita mengisi semua kolom secara langsung
    protected $guarded = ['id']; 

    // Satu Room punya banyak Player
    public function players()
    {
        return $this->hasMany(Player::class);
    }

    // Satu Room punya banyak Babak (Turns)
    public function gameTurns()
    {
        return $this->hasMany(GameTurn::class);
    }
}