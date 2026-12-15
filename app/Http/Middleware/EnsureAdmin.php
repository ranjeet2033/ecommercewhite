<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Restrict admin routes exclusively to active administrator accounts.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        if (!$user->is_admin || ($user->status ?? 'active') !== 'active') {
            abort(403, 'Administrator access required.');
        }

        return $next($request);
    }
}
