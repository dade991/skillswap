<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'swap_request_id', 'teacher_id', 'student_id',
        'title', 'description', 'status', 'platform',
        'meeting_link', 'meeting_id', 'meeting_password',
        'start_time', 'end_time', 'duration_minutes',
        'actual_duration_minutes', 'notes', 'teacher_notes',
        'student_notes', 'resources', 'homework', 'is_paid',
        'amount', 'currency', 'is_recorded', 'recording_url',
        'teacher_attended', 'student_attended', 'teacher_rating',
        'student_rating', 'reminded_at', 'cancelled_at',
        'cancellation_reason'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'reminded_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'resources' => 'array',
        'homework' => 'array',
        'is_paid' => 'boolean',
        'is_recorded' => 'boolean',
        'teacher_attended' => 'boolean',
        'student_attended' => 'boolean',
    ];

    public function swapRequest()
    {
        return $this->belongsTo(SwapRequest::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    // Check if session is upcoming
    public function isUpcoming()
    {
        return $this->start_time->isFuture() && $this->status === 'scheduled';
    }

    // Check if session is ongoing
    public function isOngoing()
    {
        return $this->status === 'ongoing';
    }

    // Get duration in hours
    public function getDurationInHoursAttribute()
    {
        return $this->duration_minutes ? round($this->duration_minutes / 60, 1) : 0;
    }

    // Cancel session
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason
        ]);
    }

    // Complete session
    public function complete($actualDuration = null)
    {
        $this->update([
            'status' => 'completed',
            'end_time' => now(),
            'actual_duration_minutes' => $actualDuration ?? $this->duration_minutes,
            'teacher_attended' => true,
            'student_attended' => true,
        ]);

        // Update teacher total hours
        $hours = ($actualDuration ?? $this->duration_minutes) / 60;
        $this->teacher->increment('total_hours', $hours);
    }
}