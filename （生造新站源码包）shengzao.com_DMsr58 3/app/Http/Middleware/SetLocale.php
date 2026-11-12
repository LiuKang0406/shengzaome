<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Set app locale and Model bilingualLocale based on route prefix
     */
    public function handle($request, Closure $next, $locale = 'zh')
    {
        // Set app locale (affects trans(), etc.)
        App::setLocale($locale);

        // Inject locale into all Models using BilingualFields trait
        app()->instance('app.locale_bilingual', $locale);

        // Single-language mode: no prefix needed
        $prefix = '';

        // Share in Views for direct use in templates
        view()->share('bilingual_locale', 'en');
        view()->share('locale_prefix', $prefix);
        view()->share('html_lang', 'en');

        return $next($request);
    }
}
