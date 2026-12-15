<?php

namespace App\Http\Middleware;

use App\Support\StoreGender;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class SetStoreGender
{
    public function handle(Request $request, Closure $next)
    {
        $queryGender = $request->query('gender');
        if (is_string($queryGender) && in_array(strtolower($queryGender), StoreGender::VALID, true)) {
            StoreGender::set($queryGender);
        } elseif (!$request->session()->has(StoreGender::SESSION_KEY) && $request->cookie(StoreGender::COOKIE_NAME)) {
            $cookieVal = strtolower((string) $request->cookie(StoreGender::COOKIE_NAME));
            if (in_array($cookieVal, StoreGender::VALID, true)) {
                $request->session()->put(StoreGender::SESSION_KEY, $cookieVal);
            }
        }

        if ($request->is('admin*')) {
            $adminSection = $request->query('section');
            if (is_string($adminSection) && in_array(strtolower($adminSection), StoreGender::ADMIN_VALID, true)) {
                StoreGender::adminSet($adminSection);
            }
        }

        View::share('currentGender', StoreGender::current());
        View::share('adminGender', StoreGender::adminCurrent());

        return $next($request);
    }
}
