<?php

use App\Enums\FormationStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;

if (!function_exists('active_locale')) {
    function active_locale(): string
    {
        return app()->getLocale();
    }
}

if (!function_exists('format_price')) {
    function format_price(float $price, string $currency = 'MAD'): string
    {
        if ($price <= 0) {
            return active_locale() === 'fr' ? 'Gratuit' : 'Free';
        }
        return number_format($price, 2, ',', ' ') . ' ' . $currency;
    }
}

if (!function_exists('seo_title')) {
    function seo_title(string $page = ''): string
    {
        $appName = config('app.name', 'Formation Platform');
        return $page ? "{$page} | {$appName}" : $appName;
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status, string $type = 'formation'): string
    {
        $enum = match($type) {
            'formation'  => FormationStatus::tryFrom($status),
            'enrollment' => EnrollmentStatus::tryFrom($status),
            'session'    => SessionStatus::tryFrom($status),
            default      => null,
        };

        if (!$enum) return "<span class='badge bg-secondary'>{$status}</span>";

        $label = $enum->label(active_locale());
        $class = $enum->badgeClass();
        return "<span class='{$class}'>{$label}</span>";
    }
}

if (!function_exists('locale_route')) {
    function locale_route(string $name, array $params = [], string $locale = null): string
    {
        $locale = $locale ?? active_locale();
        return route($name, array_merge(['locale' => $locale], $params));
    }
}

if (!function_exists('t_field')) {
    function t_field(string $field): string
    {
        return $field . '_' . active_locale();
    }
}

if (!function_exists('encrypt_id')) {
    function encrypt_id(int $id): string
    {
        return encrypt($id);
    }
}

if (!function_exists('decrypt_id')) {
    function decrypt_id(string $hash): int
    {
        return (int) decrypt($hash);
    }
}

if (!function_exists('format_duration')) {
    function format_duration(int $hours): string
    {
        if (active_locale() === 'fr') {
            return $hours === 1 ? '1 heure' : "{$hours} heures";
        }
        return $hours === 1 ? '1 hour' : "{$hours} hours";
    }
}
