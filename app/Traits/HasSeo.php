<?php
namespace App\Traits;

trait HasSeo
{
    public function getSeoTitle(string $locale = 'fr'): string
    {
        $seoField   = "seo_title_{$locale}";
        $titleField = "title_{$locale}";
        return $this->$seoField ?? $this->$titleField ?? config('app.name');
    }

    public function getMetaDescription(string $locale = 'fr'): string
    {
        $metaField  = "meta_description_{$locale}";
        $descField  = "short_description_{$locale}";
        return $this->$metaField ?? $this->$descField ?? '';
    }

    public function getCanonicalUrl(string $locale = 'fr'): string
    {
        if (method_exists($this, 'getRouteForSeo')) {
            return $this->getRouteForSeo($locale);
        }
        return url('/');
    }
}
