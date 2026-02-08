<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Message Model - сообщение в чате обсуждения
 */
class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'user_id',
        'content',
        'type',
    ];

    /**
     * Отношение к сдаче
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Отношение к пользователю
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
