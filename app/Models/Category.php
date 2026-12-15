<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'image',
        'gender',
        'is_active',
    ];

    public function scopeForGender($query, string $gender)
    {
        return $query->where('gender', $gender);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function getUrlAttribute()
    {
        if ($this->slug === 'oversized-tees' && \Illuminate\Support\Facades\Route::has('oversized-tees')) {
            return route('oversized-tees');
        } elseif ($this->slug === 'shirts' && \Illuminate\Support\Facades\Route::has('shirts')) {
            return route('shirts');
        } elseif ($this->slug === 'hoodies' && \Illuminate\Support\Facades\Route::has('hoodies')) {
            return route('hoodies');
        } elseif ($this->slug === 'cargos' && \Illuminate\Support\Facades\Route::has('cargos')) {
            return route('cargos');
        }

        return route('category.show', $this->slug);
    }
}
