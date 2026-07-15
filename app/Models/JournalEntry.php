<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'mood',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMoodEmojiAttribute()
    {
        return match ($this->mood) {
            'happy' => '😊',
            'neutral' => '😐',
            'sad' => '😔',
            'excited' => '🤩',
            'stressed' => '😫',
            default => '❓',
        };
    }
}
