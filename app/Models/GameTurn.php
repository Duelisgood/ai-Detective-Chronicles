<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameTurn extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // PENTING: Mengubah JSON di database menjadi Array PHP otomatis
    protected $casts = [
        'story_data' => 'array',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function votes()
    {
        return $this->hasMany(PlayerVote::class);
    }
}