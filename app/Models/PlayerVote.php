<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerVote extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function gameTurn()
    {
        return $this->belongsTo(GameTurn::class);
    }
}