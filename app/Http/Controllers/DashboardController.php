<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Vente;
use App\Services\Bilan;

class DashboardController extends Controller
{
    public function index()
    {
        $boutiqueId = $this->boutiqueId();

        $jour = new Bilan($boutiqueId, now()->startOfDay(), now()->endOfDay());
        $mois = new Bilan($boutiqueId, now()->startOfMonth(), now()->endOfDay());
        $quinzaine = new Bilan($boutiqueId, now()->subDays(13)->startOfDay(), now()->endOfDay());

        $produitsEnRupture = Produit::where('boutique_id', $boutiqueId)
            ->where('suivi_stock', true)
            ->whereColumn('quantite_stock', '<=', 'seuil_alerte')
            ->orderBy('quantite_stock')
            ->limit(8)
            ->get();

        $dernieresVentes = Vente::with('vendeur')
            ->where('boutique_id', $boutiqueId)
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard', [
            'demarrage' => $this->etapesDemarrage(),
            'resumeJour' => $jour->resume(),
            'resumeMois' => $mois->resume(),
            'sectionsJour' => $jour->parSection(),
            'serie' => auth()->user()->isGerant()
                ? $quinzaine->serieJournaliere()
                : array_map(fn ($j) => ['marge' => 0] + $j, $quinzaine->serieJournaliere()),
            'produitsEnRupture' => $produitsEnRupture,
            'dernieresVentes' => $dernieresVentes,
            'voitFinances' => auth()->user()->isGerant(),
        ]);
    }

    /**
     * Guide « Bien démarrer » pour un nouveau gérant : il disparaît quand le produit
     * et la première vente sont faits, ou quand le gérant le masque.
     */
    private function etapesDemarrage(): ?array
    {
        $user = auth()->user();
        $boutique = $user->boutique;
        if (! $user->isGerant() || $boutique->demarrage_masque) {
            return null;
        }

        $etapes = [
            ['titre' => 'Créer votre boutique', 'texte' => 'C\'est fait, bravo !', 'fait' => true, 'lien' => null, 'bouton' => null],
            ['titre' => 'Ajouter vos produits', 'texte' => 'Nom, prix de vente et quantité en stock. Commencez par vos 5 meilleures ventes.', 'fait' => $boutique->produits()->exists(), 'lien' => route('produits.create'), 'bouton' => 'Ajouter un produit'],
            ['titre' => 'Faire votre première vente', 'texte' => 'Touchez les produits, choisissez Espèces ou Mobile Money, validez. Le stock se met à jour tout seul.', 'fait' => $boutique->ventes()->exists(), 'lien' => route('ventes.create'), 'bouton' => 'Ouvrir la caisse'],
            ['titre' => 'Ajouter un vendeur (facultatif)', 'texte' => 'Il se connecte avec son numéro et encaisse, sans voir vos marges.', 'fait' => $boutique->users()->where('role', 'vendeur')->exists(), 'lien' => route('utilisateurs.index'), 'bouton' => 'Ajouter un vendeur'],
            ['titre' => 'Compléter l\'adresse de la boutique', 'texte' => 'Elle apparaît sur les reçus de vos clients.', 'fait' => filled($boutique->adresse), 'lien' => route('parametres.index'), 'bouton' => 'Compléter'],
        ];

        if ($etapes[1]['fait'] && $etapes[2]['fait']) {
            return null;
        }

        return [
            'etapes' => $etapes,
            'faites' => collect($etapes)->where('fait', true)->count(),
            'total' => count($etapes),
        ];
    }
}
