<?php
namespace App\Enums;

enum SessionMode: string
{
    case ONLINE = 'online';
    case ONSITE = 'onsite';
    case HYBRID = 'hybrid';

    public function label(string $locale = 'fr'): string
    {
        return match($this) {
            self::ONLINE => $locale === 'fr' ? 'En ligne'   : 'Online',
            self::ONSITE => $locale === 'fr' ? 'Présentiel' : 'On-site',
            self::HYBRID => $locale === 'fr' ? 'Hybride'    : 'Hybrid',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
