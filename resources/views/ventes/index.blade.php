@extends('layouts.app')

@section('title', 'Historique des ventes')

@php use App\Support\Activite; @endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="page-titre">Historique des ventes</h2>
    <a href="{{ route('ventes.create') }}" class="btn btn-success"><i class="ti ti-plus me-1"></i> Nouvelle vente</a>
</div>

<form method="GET" class="card card-body mb-3 d-flex flex-row flex-wrap gap-2 align-items-end">
    <div>
        <label class="form-label small mb-1" for="f-date">Date</label>
        <input id="f-date" type="date" name="date" value="{{ request('date') }}" class="form-control">
    </div>
    <div>
        <label class="form-label small mb-1" for="f-mode">Paiement</label>
        <select id="f-mode" name="mode" class="form-select">
            <option value="">Tous</option>
            @foreach (Activite::MODES_PAIEMENT as $cle => $libelle)
                <option value="{{ $cle }}" @selected(request('mode') === $cle)>{{ $libelle }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-outline-primary">Filtrer</button>
    @if (request()->hasAny(['date', 'mode']))<a href="{{ route('ventes.index') }}" class="btn btn-link">Effacer</a>@endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter mb-0">
            <thead>
                <tr><th>Date</th><th>Reçu</th><th>Table / client</th><th>Paiement</th><th>Vendeur</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
                @forelse ($ventes as $vente)
                    <tr>
                        <td class="text-nowrap">{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('ventes.show', $vente) }}">{{ $vente->numero_recu }}</a></td>
                        <td>{{ $vente->table_client ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $vente->mode_paiement === 'credit' ? 'bg-orange-lt' : 'bg-secondary-lt' }}">{{ Activite::MODES_PAIEMENT[$vente->mode_paiement] ?? $vente->mode_paiement }}</span>
                        </td>
                        <td>{{ $vente->vendeur->name }}</td>
                        <td class="text-end fw-bold text-nowrap">{{ Activite::fcfa($vente->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Aucune vente.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $ventes->links() }}</div>
@endsection
