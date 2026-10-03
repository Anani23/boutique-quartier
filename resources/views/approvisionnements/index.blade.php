@extends('layouts.app')

@section('title', 'Entrées de marchandises')

@php use App\Support\Activite; @endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
    <h2 class="page-titre">Entrées de marchandises</h2>
    <a href="{{ route('approvisionnements.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Nouvelle entrée</a>
</div>
<p class="text-secondary mb-4">Enregistrez chaque livraison fournisseur : le stock augmente et le prix d'achat des produits est mis à jour.</p>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-4"><x-kpi label="Achats du mois" :valeur="Activite::fcfa($totalMois)" icone="ti-truck-delivery" /></div>
</div>

<form method="GET" class="mb-3 d-flex gap-2">
    <label class="visually-hidden" for="f-fourn">Fournisseur</label>
    <input id="f-fourn" type="search" name="fournisseur" value="{{ request('fournisseur') }}" class="form-control" style="max-width: 300px;" placeholder="Filtrer par fournisseur">
    <button class="btn btn-outline-primary">Filtrer</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter mb-0">
            <thead><tr><th>Date</th><th>Fournisseur</th><th>Référence</th><th>Articles</th><th>Saisi par</th><th class="text-end">Montant</th></tr></thead>
            <tbody>
                @forelse ($approvisionnements as $a)
                    <tr>
                        <td><a href="{{ route('approvisionnements.show', $a) }}">{{ $a->date_reception->format('d/m/Y') }}</a></td>
                        <td>{{ $a->fournisseur ?: '—' }}</td>
                        <td>{{ $a->reference ?: '—' }}</td>
                        <td>{{ $a->lignes_count }}</td>
                        <td>{{ $a->auteur->name }}</td>
                        <td class="text-end fw-bold text-nowrap">{{ Activite::fcfa($a->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Aucune entrée enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $approvisionnements->links() }}</div>
@endsection
