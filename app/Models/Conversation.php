<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_one', 'user_two', 'swap_request_id',
        'subject', 'status', 'last_message_at',
        'user_one_read', 'user_two_read',
        'user_one_archived', 'user_two_archived',
        'user_one_deleted', 'user_two_deleted',
        'total_messages'
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'user_one_read' => 'boolean',
        'user_two_read' => 'boolean',
        'user_one_archived' => 'boolean',
        'user_two_archived' => 'boolean',
        'user_one_deleted' => 'boolean',
        'user_two_deleted' => 'boolean',
    ];

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two');
    }

    public function swapRequest()
    {
        return $this->belongsTo(SwapRequest::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    // Get the other user in conversation
    public function getOtherUser($userId)
    {
        return $this->user_one === $userId ? $this->userTwo : $this->userOne;
    }

    // Check if user has unread messages
    public function hasUnreadMessages($userId)
    {
        if ($this->user_one === $userId) {
            return !$this->user_one_read;
        }
        return !$this->user_two_read;
    }

    // Mark as read for a user
    public function markAsRead($userId)
    {
        if ($this->user_one === $userId) {
            $this->update(['user_one_read' => true]);
        } else {
            $this->update(['user_two_read' => true]);
        }
    }

    // Send a message
    public function sendMessage($userId, $content, $type = 'text')
    {
        $message = $this->messages()->create([
            'user_id' => $userId,
            'content' => $content,
            'type' => $type,
        ]);

        $this->update([
            'last_message_at' => now(),
            'total_messages' => $this->total_messages + 1,
            'user_one_read' => $this->user_one === $userId,
            'user_two_read' => $this->user_two === $userId,
        ]);

        return $message;
    }
}