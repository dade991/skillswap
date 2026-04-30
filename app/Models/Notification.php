<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'body', 'type',
        'icon', 'color', 'data', 'action_url',
        'is_read', 'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Mark as read
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    // Create notification helper
    public static function send($userId, $title, $body, $type, $data = [], $actionUrl = null)
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'data' => $data,
            'action_url' => $actionUrl,
            'icon' => self::getIcon($type),
            'color' => self::getColor($type),
        ]);
    }

    private static function getIcon($type)
    {
        return match($type) {
            'swap_request' => '🔄',
            'swap_accepted' => '✅',
            'swap_rejected' => '❌',
            'swap_completed' => '🎉',
            'new_message' => '💬',
            'new_review' => '⭐',
            'session_reminder' => '📅',
            'payment' => '💰',
            'system' => '🔔',
            default => '🔔'
        };
    }

    private static function getColor($type)
    {
        return match($type) {
            'swap_request' => '#3B82F6',
            'swap_accepted' => '#10B981',
            'swap_rejected' => '#EF4444',
            'swap_completed' => '#8B5CF6',
            'new_message' => '#F59E0B',
            'new_review' => '#F59E0B',
            'session_reminder' => '#3B82F6',
            'payment' => '#10B981',
            'system' => '#6B7280',
            default => '#3B82F6'
        };
    }
}