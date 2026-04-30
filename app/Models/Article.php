<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'skill_category_id', 'title', 'slug',
        'excerpt', 'content', 'cover_image', 'tags',
        'attachments', 'status', 'is_featured', 'is_approved',
        'allow_comments', 'views', 'likes', 'shares',
        'comments_count', 'read_time', 'meta_title',
        'meta_description', 'published_at'
    ];

    protected $casts = [
        'tags' => 'array',
        'attachments' => 'array',
        'is_featured' => 'boolean',
        'is_approved' => 'boolean',
        'allow_comments' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }
}