@extends('layouts.app')

@section('title', 'Entrée du '.$appro->date_reception->format('d/m/Y'))

@php use App\Support\Activite; @endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-titre">Entrée du {{ $appro->date_reception->format('d/m/Y') }}</h2>
    <a href="{{ route('approvisionnements.index') }}" class="btn btn-outline-secondary">Retour</a>
</div>
<div class="card">
    <div class="card-body row g-3">
        <div class="col-sm-4"><div class="text-secondary small">Fournisseur</div><div class="fw-semibold">{{ $appro->fournisseur ?: '—' }}</div></div>
        <div class="col-sm-4"><div class="text-secondary small">Référence / bon de livraison</div><div class="fw-semibold">{{ $appro->reference ?: '—' }}</div></div>
        <div class="col-sm-4"><div class="text-secondary small">Saisi par</div><div class="fw-semibold">{{ $appro->auteur->name }}</div></div>
        @if ($appro->note)<div class="col-12"><div class="text-secondary small">Note</div>{{ $appro->note }}</div>@endif
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter mb-0">
            <thead><tr><th>Produit</th><th class="text-end">Quantité</th><th class="text-end">Prix d'achat</th><th class="text-end">Sous-total</th></tr></thead>
            <tbody>
                @foreach ($appro->lignes as $l)
                    <tr><td>{{ $l->nom_produit }}</td><td class="text-end">{{ $l->quantite }}</td><td class="text-end">{{ Activite::fcfa($l->prix_achat_unitaire) }}</td><td class="text-end fw-bold">{{ Activite::fcfa($l->sous_total) }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end fs-3">{{ Activite::fcfa($appro->total) }}</th></tr></tfoot>
        </table>
    </div>
</div>
@endsection
