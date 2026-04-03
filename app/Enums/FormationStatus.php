<?php
namespace App\Enums;

enum FormationStatus: string
{
    case DRAFT     = 'draft';
    case PUBLISHED = 'published';
    case ARCHIVED  = 'archived';

    public function label(string $locale = 'fr'): string
    {
        return match($this) {
            self::DRAFT     => $locale === 'fr' ? 'Brouillon' : 'Draft',
            self::PUBLISHED => $locale === 'fr' ? 'Publié'    : 'Published',
            self::ARCHIVED  => $locale === 'fr' ? 'Archivé'   : 'Archived',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::DRAFT     => 'badge bg-warning text-dark',
            self::PUBLISHED => 'badge bg-success',
            self::ARCHIVED  => 'badge bg-secondary',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
