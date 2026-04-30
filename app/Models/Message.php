<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id', 'user_id', 'content', 'type',
        'file_url', 'file_name', 'file_size', 'file_type',
        'is_read', 'is_edited', 'is_deleted', 'is_reported',
        'report_reason', 'reactions', 'reply_to_id',
        'read_at', 'edited_at', 'deleted_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_edited' => 'boolean',
        'is_deleted' => 'boolean',
        'is_reported' => 'boolean',
        'reactions' => 'array',
        'read_at' => 'datetime',
        'edited_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replyTo()
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    public function replies()
    {
        return $this->hasMany(Message::class, 'reply_to_id');
    }

    // Mark message as read
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    // Edit message
    public function editMessage($newContent)
    {
        $this->update([
            'content' => $newContent,
            'is_edited' => true,
            'edited_at' => now()
        ]);
    }

    // Soft delete message
    public function deleteMessage()
    {
        $this->update([
            'is_deleted' => true,
            'content' => 'This message was deleted',
            'deleted_at' => now()
        ]);
    }

    // Add reaction
    public function addReaction($userId, $emoji)
    {
        $reactions = $this->reactions ?? [];
        $reactions[$userId] = $emoji;
        $this->update(['reactions' => $reactions]);
    }

    // Remove reaction
    public function removeReaction($userId)
    {
        $reactions = $this->reactions ?? [];
        unset($reactions[$userId]);
        $this->update(['reactions' => $reactions]);
    }
}