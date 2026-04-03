<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'name_fr', 'name_en', 'slug_fr', 'slug_en', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // ADD THIS
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getName(): string
    {
        $field = 'name_' . app()->getLocale();
        return $this->$field ?? $this->name_fr;
    }

    public function getSlug(): string
    {
        $field = 'slug_' . app()->getLocale();
        return $this->$field ?? $this->slug_fr;
    }
}