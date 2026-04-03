<?php
namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(fn($m) => $m->generateSlugs());
        static::updating(fn($m) => $m->generateSlugs());
    }

    public function generateSlugs(): void
    {
        if (isset($this->title_fr)) {
            $this->slug_fr = $this->uniqueSlug(Str::slug($this->title_fr), 'slug_fr');
            $this->slug_en = $this->uniqueSlug(Str::slug($this->title_en), 'slug_en');
        } elseif (isset($this->name_fr)) {
            $this->slug_fr = $this->uniqueSlug(Str::slug($this->name_fr), 'slug_fr');
            $this->slug_en = $this->uniqueSlug(Str::slug($this->name_en), 'slug_en');
        }
    }

    protected function uniqueSlug(string $slug, string $column): string
    {
        $original = $slug;
        $count    = 1;
        while (
            static::where($column, $slug)
                ->when($this->exists, fn($q) => $q->where('id', '!=', $this->id))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }
        return $slug;
    }
}
