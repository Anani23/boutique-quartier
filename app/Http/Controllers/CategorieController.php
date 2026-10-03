<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Support\Activite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::where('boutique_id', $this->boutiqueId())
            ->withCount('produits')
            ->orderBy('nom')
            ->get()
            ->groupBy('section');

        return view('categories.index', ['categories' => $categories, 'sections' => Activite::SECTIONS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'section' => ['required', Rule::in(array_keys(Activite::SECTIONS))],
        ]);
        $data['boutique_id'] = $this->boutiqueId();

        Categorie::create($data);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, Categorie $categorie)
    {
        abort_unless($categorie->boutique_id === $this->boutiqueId(), 403);
        $categorie->update($request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'section' => ['required', Rule::in(array_keys(Activite::SECTIONS))],
        ]));

        return back()->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie)
    {
        abort_unless($categorie->boutique_id === $this->boutiqueId(), 403);
        $categorie->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }
}
