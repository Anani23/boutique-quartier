<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Déconnecte immédiatement un compte désactivé, même s'il avait une session ouverte. */
class EnsureUserActif
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->actif === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['identifiant' => 'Ce compte a été désactivé par le gérant de la boutique.']);
        }

        return $next($request);
    }
}
