<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'image_path',
        'video_url',
        'is_video',
        'sort_order',
        'gender',
        'is_active',
    ];

    public function scopeForGender($query, string $gender)
    {
        return $query->where('gender', $gender);
    }

    protected $casts = [
        'is_video' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
