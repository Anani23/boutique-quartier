<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Entrées de marchandises : chaque réception fournisseur augmente le stock
 * et met à jour le prix d'achat des produits (dernier coût connu).
 */
class ApprovisionnementController extends Controller
{
    public function index(Request $request)
    {
        $approvisionnements = Approvisionnement::with('auteur')
            ->withCount('lignes')
            ->where('boutique_id', $this->boutiqueId())
            ->when($request->filled('fournisseur'), fn ($q) => $q->where('fournisseur', 'like', '%'.$request->fournisseur.'%'))
            ->latest('date_reception')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalMois = Approvisionnement::where('boutique_id', $this->boutiqueId())
            ->whereBetween('date_reception', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateTimeString()])
            ->sum('total');

        return view('approvisionnements.index', compact('approvisionnements', 'totalMois'));
    }

    public function create()
    {
        $produits = Produit::with('categorie')
            ->where('boutique_id', $this->boutiqueId())
            ->where('suivi_stock', true)
            ->orderBy('nom')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nom' => $p->nom,
                'prix_achat' => (float) $p->prix_achat,
                'stock' => $p->quantite_stock,
                'categorie' => $p->categorie->nom ?? '',
            ])->values();

        $fournisseurs = Approvisionnement::where('boutique_id', $this->boutiqueId())
            ->whereNotNull('fournisseur')
            ->distinct()
            ->orderBy('fournisseur')
            ->pluck('fournisseur');

        return view('approvisionnements.create', compact('produits', 'fournisseurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fournisseur' => ['nullable', 'string', 'max:120'],
            'reference' => ['nullable', 'string', 'max:60'],
            'date_reception' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:255'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => [
                'required',
                Rule::exists('produits', 'id')->where('boutique_id', $this->boutiqueId())->where('suivi_stock', true),
            ],
            'lignes.*.quantite' => ['required', 'integer', 'min:1', 'max:100000'],
            'lignes.*.prix_achat_unitaire' => ['required', 'numeric', 'min:0'],
        ]);

        $appro = DB::transaction(function () use ($data) {
            $appro = Approvisionnement::create([
                'boutique_id' => $this->boutiqueId(),
                'user_id' => Auth::id(),
                'fournisseur' => $data['fournisseur'] ?? null,
                'reference' => $data['reference'] ?? null,
                'date_reception' => $data['date_reception'],
                'note' => $data['note'] ?? null,
                'total' => 0,
            ]);

            $total = 0;
            foreach ($data['lignes'] as $ligne) {
                $produit = Produit::where('boutique_id', $this->boutiqueId())
                    ->lockForUpdate()
                    ->findOrFail($ligne['produit_id']);

                $sousTotal = $ligne['quantite'] * $ligne['prix_achat_unitaire'];
                $appro->lignes()->create([
                    'produit_id' => $produit->id,
                    'nom_produit' => $produit->nom,
                    'quantite' => $ligne['quantite'],
                    'prix_achat_unitaire' => $ligne['prix_achat_unitaire'],
                    'sous_total' => $sousTotal,
                ]);

                $produit->quantite_stock += $ligne['quantite'];
                $produit->prix_achat = $ligne['prix_achat_unitaire'];
                $produit->save();

                $total += $sousTotal;
            }

            $appro->update(['total' => $total]);

            return $appro;
        });

        return redirect()->route('approvisionnements.show', $appro)
            ->with('success', 'Entrée de marchandises enregistrée : le stock a été mis à jour.');
    }

    public function show(Approvisionnement $approvisionnement)
    {
        abort_unless($approvisionnement->boutique_id === $this->boutiqueId(), 403);
        $approvisionnement->load('lignes', 'auteur');

        return view('approvisionnements.show', ['appro' => $approvisionnement]);
    }
}
