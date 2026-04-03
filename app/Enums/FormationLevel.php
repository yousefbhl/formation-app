<?php
namespace App\Enums;

enum FormationLevel: string
{
    case BEGINNER     = 'beginner';
    case INTERMEDIATE = 'intermediate';
    case ADVANCED     = 'advanced';

    public function label(string $locale = 'fr'): string
    {
        return match($this) {
            self::BEGINNER     => $locale === 'fr' ? 'Débutant'      : 'Beginner',
            self::INTERMEDIATE => $locale === 'fr' ? 'Intermédiaire' : 'Intermediate',
            self::ADVANCED     => $locale === 'fr' ? 'Avancé'        : 'Advanced',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
