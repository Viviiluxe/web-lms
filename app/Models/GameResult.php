<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameResult extends Model
{
    protected $fillable = [
        'user_id',
        'game_key',
        'score',
        'total_questions',
        'correct_answers',
        'duration_seconds',
        'played_at',
    ];

    protected $casts = [
        'played_at' => 'datetime',
    ];
}
