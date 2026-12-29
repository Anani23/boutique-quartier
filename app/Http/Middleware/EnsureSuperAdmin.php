<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(
            $request->user()?->estSuperAdmin(),
            404
        );

        return $next($request);
    }
}
