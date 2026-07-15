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

    public function getMoodBadgeClassAttribute()
    {
        return match ($this->mood) {
            'happy' => 'border-l-4 border-green-500',
            'neutral' => 'border-l-4 border-gray-500',
            'sad' => 'border-l-4 border-blue-500',
            'excited' => 'border-l-4 border-yellow-500',
            'stressed' => 'border-l-4 border-red-500',
        };
    }
}
