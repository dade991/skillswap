<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SwapRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_id', 'receiver_id', 'requester_skill_id',
        'receiver_skill_id', 'title', 'message', 'status',
        'type', 'amount', 'currency', 'duration_weeks',
        'sessions_per_week', 'minutes_per_session', 'scheduled_at',
        'accepted_at', 'completed_at', 'cancelled_at',
        'cancellation_reason', 'requester_completed',
        'receiver_completed', 'is_disputed', 'dispute_reason'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'accepted_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'requester_completed' => 'boolean',
        'receiver_completed' => 'boolean',
        'is_disputed' => 'boolean',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function requesterSkill()
    {
        return $this->belongsTo(UserSkill::class, 'requester_skill_id');
    }

    public function receiverSkill()
    {
        return $this->belongsTo(UserSkill::class, 'receiver_skill_id');
    }

    public function sessions()
    {
        return $this->hasMany(SkillSession::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function conversation()
    {
        return $this->hasOne(Conversation::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    // Accept swap
    public function accept()
    {
        $this->update([
            'status' => 'accepted',
            'accepted_at' => now()
        ]);

        Conversation::firstOrCreate([
            'user_one' => min($this->requester_id, $this->receiver_id),
            'user_two' => max($this->requester_id, $this->receiver_id),
        ], [
            'swap_request_id' => $this->id
        ]);
    }

    // Complete swap
    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);

        $this->requester->increment('completed_swaps');
        $this->receiver->increment('completed_swaps');
    }

    // Cancel swap
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason
        ]);
    }
}