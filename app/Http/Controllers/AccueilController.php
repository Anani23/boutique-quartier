<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Support\Activite;

/** Page publique de présentation (vitrine commerciale). */
class AccueilController extends Controller
{
    public function __invoke()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('accueil', [
            'prix' => Paiement::prix(),
            'types' => Activite::TYPES,
            'whatsapp' => config('app.contact_whatsapp'),
            'demo' => config('app.demo_actif'),
        ]);
    }
}
