<?php
namespace App\Enums;

enum SessionStatus: string
{
    case SCHEDULED = 'scheduled';
    case ONGOING   = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(string $locale = 'fr'): string
    {
        return match($this) {
            self::SCHEDULED => $locale === 'fr' ? 'Planifiée' : 'Scheduled',
            self::ONGOING   => $locale === 'fr' ? 'En cours'  : 'Ongoing',
            self::COMPLETED => $locale === 'fr' ? 'Terminée'  : 'Completed',
            self::CANCELLED => $locale === 'fr' ? 'Annulée'   : 'Cancelled',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::SCHEDULED => 'badge bg-info',
            self::ONGOING   => 'badge bg-primary',
            self::COMPLETED => 'badge bg-success',
            self::CANCELLED => 'badge bg-danger',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
