<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('lang')) {
            $lang = $request->input('lang') === 'ar' ? 'ar' : 'en';
            session(['lang' => $lang]);
        }

        $lang = session('lang', 'en');
        app()->setLocale($lang);

        view()->share('lang', $lang);
        view()->share('isArabic', $lang === 'ar');
        view()->share('dir', $lang === 'ar' ? 'rtl' : 'ltr');

        return $next($request);
    }
}
