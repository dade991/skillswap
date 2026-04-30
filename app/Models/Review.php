<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'swap_request_id', 'skill_session_id', 'reviewer_id',
        'reviewee_id', 'skill_id', 'rating', 'communication_rating',
        'knowledge_rating', 'punctuality_rating', 'overall_rating',
        'title', 'comment', 'tags', 'is_public', 'is_featured',
        'is_reported', 'report_reason', 'is_approved',
        'helpful_count', 'approved_at'
    ];

    protected $casts = [
        'tags' => 'array',
        'is_public' => 'boolean',
        'is_featured' => 'boolean',
        'is_reported' => 'boolean',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function swapRequest()
    {
        return $this->belongsTo(SwapRequest::class);
    }

    public function skillSession()
    {
        return $this->belongsTo(SkillSession::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviewee()
    {
        return $this->belongsTo(User::class, 'reviewee_id');
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    // Get star rating display
    public function getStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    // Get average of all sub ratings
    public function getAverageSubRatingAttribute()
    {
        $ratings = array_filter([
            $this->communication_rating,
            $this->knowledge_rating,
            $this->punctuality_rating,
        ]);

        return count($ratings) > 0 ? round(array_sum($ratings) / count($ratings), 1) : null;
    }
}