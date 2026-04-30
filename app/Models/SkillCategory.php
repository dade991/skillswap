<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'icon',
        'color', 'image', 'banner_image', 'parent_id',
        'is_active', 'is_featured', 'sort_order',
        'total_skills', 'total_users', 'total_swaps',
        'meta_title', 'meta_description'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function parent()
    {
        return $this->belongsTo(SkillCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(SkillCategory::class, 'parent_id');
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // Auto generate slug
    public static function boot()
    {
        parent::boot();
        static::creating(function ($category) {
            $category->slug = str()->slug($category->name);
        });
    }
}