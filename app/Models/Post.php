<?php

namespace App\Models;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'body',
        'cover_path', 'gallery', 'video_url',
        'is_published', 'published_at',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->where('published_at', '<=', now());
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path
            ? Storage::disk('public')->url($this->cover_path)
            : null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    public function comments()
    {
        return $this->hasMany(PostComment::class);
    }

    public function likedBy()
    {
        return $this->belongsToMany(User::class, 'post_likes')->withTimestamps();
    }

    public function isLikedBy(?User $user): bool
    {
        return $user ? $this->likedBy()->where('users.id', $user->id)->exists() : false;
    }
}
