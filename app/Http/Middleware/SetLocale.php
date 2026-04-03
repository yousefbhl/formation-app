<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale') ?? session('locale') ?? config('app.locale');

        if (!in_array($locale, config('app.available_locales', ['fr', 'en']))) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);
        session(['locale' => $locale]);

        if (auth()->check() && auth()->user()->locale !== $locale) {
            auth()->user()->update(['locale' => $locale]);
        }

        return $next($request);
    }
}
