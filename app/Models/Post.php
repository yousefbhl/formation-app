<?php
namespace App\Models;

use App\Traits\HasSlug;
use App\Traits\HasSeo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, HasSlug, HasSeo, SoftDeletes;

    protected $fillable = [
        'category_id','author_id','title_fr','title_en','slug_fr','slug_en',
        'content_fr','content_en','image','status','published_at',
        'seo_title_fr','seo_title_en','meta_description_fr','meta_description_en',
    ];

    protected $casts = ['published_at' => 'datetime'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getTitle(): string
    {
        $field = 'title_' . app()->getLocale();
        return $this->$field ?? $this->title_fr;
    }

    public function getContent(): string
    {
        $field = 'content_' . app()->getLocale();
        return $this->$field ?? $this->content_fr;
    }

    public function getSlug(): string
    {
        $field = 'slug_' . app()->getLocale();
        return $this->$field ?? $this->slug_fr;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
