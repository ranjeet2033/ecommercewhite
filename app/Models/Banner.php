<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'image_path',
        'mobile_image_path',
        'btn_text',
        'btn_link',
        'sort_order',
        'gender',
        'is_active',
    ];

    public function scopeForGender($query, string $gender)
    {
        return $query->where('gender', $gender);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
