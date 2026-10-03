<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function boutiqueId(): int
    {
        return Auth::user()->boutique_id;
    }

    /** Le compte de démonstration ne peut ni créer d'utilisateurs ni payer d'abonnement. */
    protected function refuserEnDemo(): void
    {
        $boutiqueDemo = \App\Models\User::where('email', config('app.demo_email'))->value('boutique_id');
        abort_if($boutiqueDemo && Auth::user()->boutique_id === $boutiqueDemo, 403, 'Action désactivée dans la démonstration. Créez votre propre boutique pour l\'utiliser.');
    }
}
