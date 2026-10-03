<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use App\Support\Activite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $produits = Produit::with('categorie')
            ->where('boutique_id', $this->boutiqueId())
            ->when($request->filled('q'), fn ($q) => $q->where('nom', 'like', '%'.$request->q.'%'))
            ->when($request->filled('section'), fn ($q) => $q->whereHas('categorie', fn ($c) => $c->where('section', $request->section)))
            ->when($request->boolean('alerte'), fn ($q) => $q->where('suivi_stock', true)->whereColumn('quantite_stock', '<=', 'seuil_alerte'))
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        $valeurStock = Produit::where('boutique_id', $this->boutiqueId())
            ->where('suivi_stock', true)
            ->selectRaw('COALESCE(SUM(quantite_stock * prix_achat), 0) as achat, COALESCE(SUM(quantite_stock * prix_vente), 0) as vente')
            ->first();

        return view('produits.index', [
            'produits' => $produits,
            'sections' => Activite::SECTIONS,
            'valeurStock' => $valeurStock,
        ]);
    }

    public function create()
    {
        $categories = Categorie::where('boutique_id', $this->boutiqueId())->orderBy('section')->orderBy('nom')->get();

        return view('produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['boutique_id'] = $this->boutiqueId();

        Produit::create($data);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté.');
    }

    public function edit(Produit $produit)
    {
        $this->authorizeBoutique($produit);
        $categories = Categorie::where('boutique_id', $this->boutiqueId())->orderBy('section')->orderBy('nom')->get();

        return view('produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $this->authorizeBoutique($produit);
        $produit->update($this->validateData($request));

        return redirect()->route('produits.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Produit $produit)
    {
        $this->authorizeBoutique($produit);

        $dejaUtilise = \App\Models\LigneVente::where('produit_id', $produit->id)->exists()
            || \App\Models\LigneApprovisionnement::where('produit_id', $produit->id)->exists();
        if ($dejaUtilise) {
            return back()->with('error', "« {$produit->nom} » figure déjà dans des ventes ou des entrées de marchandises : il ne peut pas être supprimé sans fausser la comptabilité. Mettez plutôt son stock à 0.");
        }

        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'categorie_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('boutique_id', $this->boutiqueId()),
            ],
            'prix_achat' => ['required', 'numeric', 'min:0'],
            'prix_vente' => ['required', 'numeric', 'min:0'],
            'quantite_stock' => ['nullable', 'integer', 'min:0'],
            'seuil_alerte' => ['nullable', 'integer', 'min:0'],
            'suivi_stock' => ['nullable', 'boolean'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $data['suivi_stock'] = $request->boolean('suivi_stock');
        $data['quantite_stock'] = $data['suivi_stock'] ? (int) ($data['quantite_stock'] ?? 0) : 0;
        $data['seuil_alerte'] = (int) ($data['seuil_alerte'] ?? 5);
        if (empty($data['image_url'])) {
            unset($data['image_url']);
        }

        return $data;
    }

    private function authorizeBoutique(Produit $produit): void
    {
        abort_unless($produit->boutique_id === $this->boutiqueId(), 403);
    }
}
