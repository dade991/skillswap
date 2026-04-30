<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'bio', 'avatar',
        'location', 'profession', 'phone', 'website',
        'linkedin', 'twitter', 'github', 'hourly_rate',
        'currency', 'is_available', 'is_verified', 'is_banned',
        'completed_swaps', 'total_hours', 'average_rating',
        'total_reviews', 'timezone', 'language', 'account_type',
        'last_active_at', 'verified_at'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_active_at' => 'datetime',
        'verified_at' => 'datetime',
        'is_available' => 'boolean',
        'is_verified' => 'boolean',
        'is_banned' => 'boolean',
    ];

    // Skills offered
    public function skillsOffered()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')
                    ->withPivot('type', 'level', 'years_experience', 'description', 'portfolio_url', 'is_verified', 'total_sessions', 'rating')
                    ->wherePivot('type', 'offer')
                    ->withTimestamps();
    }

    // Skills wanted
    public function skillsWanted()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')
                    ->withPivot('type', 'level', 'description')
                    ->wherePivot('type', 'want')
                    ->withTimestamps();
    }

    // Sent swap requests
    public function sentSwapRequests()
    {
        return $this->hasMany(SwapRequest::class, 'requester_id');
    }

    // Received swap requests
    public function receivedSwapRequests()
    {
        return $this->hasMany(SwapRequest::class, 'receiver_id');
    }

    // Sessions as teacher
    public function sessionsAsTeacher()
    {
        return $this->hasMany(SkillSession::class, 'teacher_id');
    }

    // Sessions as student
    public function sessionsAsStudent()
    {
        return $this->hasMany(SkillSession::class, 'student_id');
    }

    // Reviews received
    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'reviewee_id');
    }

    // Reviews given
    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    // Conversations
    public function conversations()
    {
        return Conversation::where('user_one', $this->id)
                           ->orWhere('user_two', $this->id);
    }

    // Notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Saved profiles
    public function savedProfiles()
    {
        return $this->hasMany(SavedProfile::class);
    }

    // Articles
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // Transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Reports made
    public function reportsMade()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    // Reports received
    public function reportsReceived()
    {
        return $this->hasMany(Report::class, 'reported_id');
    }

    // Update average rating
    public function updateAverageRating()
    {
        $avg = $this->reviewsReceived()->avg('rating') ?? 0;
        $total = $this->reviewsReceived()->count();
        $this->update([
            'average_rating' => round($avg, 1),
            'total_reviews' => $total
        ]);
    }

    // Check if user is online
    public function isOnline()
    {
        return $this->last_active_at && $this->last_active_at->diffInMinutes(now()) < 5;
    }

    // Get avatar url
    public function getAvatarUrlAttribute()
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=3B82F6&color=fff';
    }
}