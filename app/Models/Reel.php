<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reel extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'caption',
        'video_path',
        'poster_path',
        'product_id',
        'gender',
        'badge_text',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeForGender($query, string $gender)
    {
        return $query->whereIn('gender', [$gender, 'all']);
    }

    /**
     * Resolved URL for HTML5 <video> or external video/embed links.
     */
    public function getResolvedVideoUrlAttribute(): ?string
    {
        if (!$this->video_path) {
            return null;
        }
        $path = trim($this->video_path);
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    }

    /**
     * Resolved URL for poster thumbnail (uploaded poster -> linked product image -> default gender studio visual).
     */
    public function getResolvedPosterUrlAttribute(): string
    {
        if ($this->poster_path) {
            $path = trim($this->poster_path);
            return (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
                ? $path
                : asset(ltrim($path, '/'));
        }

        if ($this->relationLoaded('product') && $this->product && $this->product->images && $this->product->images->isNotEmpty()) {
            return asset(ltrim($this->product->images->first()->file_path, '/'));
        }

        return asset($this->gender === 'women' ? 'images/women_hero_studio.jpg' : 'images/hero_studio_1.jpg');
    }

    /**
     * Determine whether video URL is a YouTube/Vimeo/Instagram embeddable social URL vs direct HTML5 video.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        $url = $this->resolved_video_url;
        if (!$url) {
            return null;
        }

        // YouTube watch / shorts / youtu.be
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{6,})~i', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&rel=0&playsinline=1';
        }

        // Instagram Reel / Post
        if (preg_match('~instagram\.com/(?:reel|reels|p)/([A-Za-z0-9_-]+)~i', $url, $m)) {
            return 'https://www.instagram.com/reel/' . $m[1] . '/embed';
        }

        return null;
    }

    public function getIsDirectVideoAttribute(): bool
    {
        return (bool) $this->resolved_video_url && !$this->embed_url;
    }
}
