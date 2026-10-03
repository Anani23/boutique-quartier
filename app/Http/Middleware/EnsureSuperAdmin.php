<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(
            $request->user() && in_array(strtolower($request->user()->email), array_map('strtolower', config('abonnement.superadmins')), true),
            404
        );

        return $next($request);
    }
}
