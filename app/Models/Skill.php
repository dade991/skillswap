<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'subcategory',
        'description', 'icon', 'color', 'is_active',
        'is_featured', 'total_users', 'total_swaps'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // Users who offer this skill
    public function usersWhoOffer()
    {
        return $this->belongsToMany(User::class, 'user_skills')
                    ->wherePivot('type', 'offer')
                    ->withPivot('level', 'years_experience', 'description', 'portfolio_url', 'is_verified', 'rating')
                    ->withTimestamps();
    }

    // Users who want this skill
    public function usersWhoWant()
    {
        return $this->belongsToMany(User::class, 'user_skills')
                    ->wherePivot('type', 'want')
                    ->withPivot('level', 'description')
                    ->withTimestamps();
    }

    // Category relationship
    public function skillCategory()
    {
        return $this->belongsTo(SkillCategory::class);
    }

    // Auto generate slug
    public static function boot()
    {
        parent::boot();
        static::creating(function ($skill) {
            $skill->slug = str()->slug($skill->name);
        });
    }
}