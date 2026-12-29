<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Console du propriétaire de la plateforme : toutes les boutiques inscrites,
 * leur abonnement, et l'activation manuelle après un paiement Mobile Money.
 */
class AdminController extends Controller
{
    public function index(Request $request)
    {
        $boutiques = Boutique::withCount(['users', 'produits', 'ventes'])
            ->with(['users' => fn ($q) => $q->where('role', 'gerant')])
            ->when($request->filled('q'), fn ($q) => $q->where('nom', 'like', '%'.$request->q.'%'))
            ->when($request->filled('statut'), fn ($q) => $q->where('abonnement_statut', $request->statut))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $stats = [
            'total' => Boutique::count(),
            'essai' => Boutique::where('abonnement_statut', 'essai')->count(),
            'actif' => Boutique::where('abonnement_statut', 'actif')->where('abonnement_expire_le', '>', now())->count(),
            'expire' => Boutique::where('abonnement_statut', 'expire')->count(),
            'revenus_mois' => Paiement::where('statut', 'reussi')->where('created_at', '>=', now()->startOfMonth())->sum('montant'),
        ];

        return view('admin.index', compact('boutiques', 'stats'));
    }

    public function prolonger(Request $request, Boutique $boutique)
    {
        $data = $request->validate([
            'plan' => ['required', 'in:mensuel,annuel,essai7'],
            'encaisse' => ['nullable', 'boolean'],
        ]);

        if ($data['plan'] === 'essai7') {
            $boutique->update([
                'abonnement_statut' => Boutique::STATUT_ESSAI,
                'essai_expire_le' => max(now(), $boutique->essai_expire_le ?? now())->copy()->addDays(7),
            ]);

            return back()->with('success', "Essai de « {$boutique->nom} » prolongé de 7 jours.");
        }

        $base = $boutique->abonnement_expire_le && $boutique->abonnement_expire_le->isFuture() ? $boutique->abonnement_expire_le : now();
        $boutique->update([
            'plan' => $data['plan'],
            'abonnement_statut' => Boutique::STATUT_ACTIF,
            'abonnement_expire_le' => $data['plan'] === 'annuel' ? $base->copy()->addYear() : $base->copy()->addMonth(),
        ]);

        if ($request->boolean('encaisse')) {
            Paiement::create([
                'boutique_id' => $boutique->id,
                'plan' => $data['plan'],
                'montant' => Paiement::prix()[$data['plan']],
                'transaction_id' => 'MANUEL-'.$boutique->id.'-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'statut' => Paiement::STATUT_REUSSI,
                'mode_paiement' => 'Mobile Money (manuel)',
            ]);
        }

        return back()->with('success', "Abonnement {$data['plan']} activé pour « {$boutique->nom} » jusqu'au ".$boutique->abonnement_expire_le->format('d/m/Y').'.');
    }

    /** Le gérant a oublié son mot de passe (il vous a écrit sur WhatsApp) : on lui en donne un nouveau. */
    public function reinitialiserGerant(Boutique $boutique)
    {
        $gerant = $boutique->users()->where('role', 'gerant')->orderBy('id')->firstOrFail();
        $nouveau = UtilisateurController::motDePasseSimple();
        $gerant->update(['password' => \Illuminate\Support\Facades\Hash::make($nouveau)]);

        return back()->with('success', "Nouveau mot de passe de {$gerant->name} ({$gerant->identifiant()}) : {$nouveau}. Envoyez-le-lui, il ne sera plus affiché.");
    }
}
