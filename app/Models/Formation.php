<?php
namespace App\Models;

use App\Enums\FormationStatus;
use App\Enums\FormationLevel;
use App\Traits\HasSlug;
use App\Traits\HasSeo;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Formation extends Model
{
    use HasFactory, HasSlug, HasSeo, LogsActivity, SoftDeletes;

    protected $fillable = [
        'category_id','title_fr','title_en','slug_fr','slug_en',
        'short_description_fr','short_description_en',
        'description_fr','description_en',
        'image','price','duration','level','status','published_at',
        'seo_title_fr','seo_title_en','meta_description_fr','meta_description_en',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'price'        => 'decimal:2',
        'status'       => FormationStatus::class,
        'level'        => FormationLevel::class,
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sessions()
    {
        return $this->hasMany(FormationSession::class);
    }

    public function getTitle(): string
    {
        $field = 'title_' . app()->getLocale();
        return $this->$field ?? $this->title_fr;
    }

    public function getShortDescription(): string
    {
        $field = 'short_description_' . app()->getLocale();
        return $this->$field ?? $this->short_description_fr ?? '';
    }

    public function getDescription(): string
    {
        $field = 'description_' . app()->getLocale();
        return $this->$field ?? $this->description_fr ?? '';
    }

    public function getSlug(): string
    {
        $field = 'slug_' . app()->getLocale();
        return $this->$field ?? $this->slug_fr;
    }

    public function getRouteForSeo(string $locale): string
    {
        $slug = $locale === 'fr' ? $this->slug_fr : $this->slug_en;
        return route('public.formations.show', ['locale' => $locale, 'slug' => $slug]);
    }

    public function scopePublished($query)
    {
        return $query->where('status', FormationStatus::PUBLISHED);
    }
}
