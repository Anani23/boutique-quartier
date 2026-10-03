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
}
