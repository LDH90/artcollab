<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'session_id',
        'role',
        'message',
        'language',
        'status',
        'escalation_reason',
        'is_quick_reply',
        'metadata',
    ];

    protected $casts = [
        'is_quick_reply' => 'boolean',
        'metadata' => 'array',
    ];

    public function scopeBySession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeEscalated($query)
    {
        return $query->where('status', 'escalated');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
