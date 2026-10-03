<?php

namespace App\Http\Controllers;

use App\Models\Depense;
use App\Support\Activite;
use App\Support\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DepenseController extends Controller
{
    public function index(Request $request)
    {
        [$debut, $fin] = Periode::depuis($request);

        $query = Depense::with('auteur')
            ->where('boutique_id', $this->boutiqueId())
            ->whereBetween('date_depense', [$debut->toDateString(), $fin->copy()->endOfDay()->toDateTimeString()]);

        $total = (clone $query)->sum('montant');
        $parCategorie = (clone $query)
            ->selectRaw('categorie, SUM(montant) as total')
            ->groupBy('categorie')
            ->orderByDesc('total')
            ->get();

        $depenses = $query->latest('date_depense')->latest('id')->paginate(20)->withQueryString();

        return view('depenses.index', [
            'depenses' => $depenses,
            'total' => $total,
            'parCategorie' => $parCategorie,
            'types' => Activite::TYPES_DEPENSE,
            'debut' => $debut,
            'fin' => $fin,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categorie' => ['required', Rule::in(array_keys(Activite::TYPES_DEPENSE))],
            'libelle' => ['required', 'string', 'max:150'],
            'montant' => ['required', 'numeric', 'min:1'],
            'date_depense' => ['required', 'date', 'before_or_equal:today'],
        ]);

        Depense::create($data + ['boutique_id' => $this->boutiqueId(), 'user_id' => Auth::id()]);

        return back()->with('success', 'Dépense enregistrée.');
    }

    public function destroy(Depense $depense)
    {
        abort_unless($depense->boutique_id === $this->boutiqueId(), 403);
        $depense->delete();

        return back()->with('success', 'Dépense supprimée.');
    }
}
