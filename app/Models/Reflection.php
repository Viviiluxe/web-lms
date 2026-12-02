<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reflection extends Model
{
    protected $fillable = [
        'user_id',
        'learning_target_id',
        'reflection',
        'mood',
        'prompt',
        'obstacles',
        'improvement_plan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function learningTarget(): BelongsTo
    {
        return $this->belongsTo(LearningTarget::class);
    }
}
