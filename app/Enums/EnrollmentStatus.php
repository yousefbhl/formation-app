<?php
namespace App\Enums;

enum EnrollmentStatus: string
{
    case PENDING   = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';

    public function label(string $locale = 'fr'): string
    {
        return match($this) {
            self::PENDING   => $locale === 'fr' ? 'En attente' : 'Pending',
            self::CONFIRMED => $locale === 'fr' ? 'Confirmée'  : 'Confirmed',
            self::CANCELLED => $locale === 'fr' ? 'Annulée'    : 'Cancelled',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING   => 'badge bg-warning text-dark',
            self::CONFIRMED => 'badge bg-success',
            self::CANCELLED => 'badge bg-danger',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
