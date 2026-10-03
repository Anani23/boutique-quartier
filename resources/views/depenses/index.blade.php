@extends('layouts.app')

@section('title', 'Dépenses')

@php use App\Support\Activite; @endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h2 class="page-titre">Dépenses</h2>
        <p class="text-secondary mb-0">Loyer, salaires, électricité, gaz… Elles sont déduites de la marge pour calculer le bénéfice net.</p>
    </div>
    <x-periode :debut="$debut" :fin="$fin" />
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Ajouter une dépense</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('depenses.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="d-cat">Type</label>
                        <select id="d-cat" name="categorie" class="form-select" required>
                            @foreach ($types as $cle => $libelle)
                                <option value="{{ $cle }}" @selected(old('categorie') === $cle)>{{ $libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="d-lib">Libellé</label>
                        <input id="d-lib" type="text" name="libelle" value="{{ old('libelle') }}" maxlength="150" class="form-control" placeholder="Ex. : Facture CEET septembre" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="d-montant">Montant (FCFA)</label>
                            <input id="d-montant" type="number" name="montant" value="{{ old('montant') }}" min="1" step="1" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="d-date">Date</label>
                            <input id="d-date" type="date" name="date_depense" value="{{ old('date_depense', now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100">Enregistrer</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Répartition</h3><div class="card-actions fw-bold">{{ Activite::fcfa($total) }}</div></div>
            <div class="list-group list-group-flush">
                @forelse ($parCategorie as $c)
                    <div class="list-group-item d-flex justify-content-between"><span>{{ $types[$c->categorie] ?? $c->categorie }}</span><span class="fw-semibold">{{ Activite::fcfa($c->total) }}</span></div>
                @empty
                    <div class="list-group-item text-secondary">Aucune dépense sur la période.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter mb-0">
                    <thead><tr><th>Date</th><th>Type</th><th>Libellé</th><th>Saisi par</th><th class="text-end">Montant</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($depenses as $d)
                            <tr>
                                <td class="text-nowrap">{{ $d->date_depense->format('d/m/Y') }}</td>
                                <td><span class="badge bg-secondary-lt">{{ $types[$d->categorie] ?? $d->categorie }}</span></td>
                                <td>{{ $d->libelle }}</td>
                                <td>{{ $d->auteur->name }}</td>
                                <td class="text-end fw-bold text-nowrap">{{ Activite::fcfa($d->montant) }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('depenses.destroy', $d) }}" onsubmit="return confirm('Supprimer cette dépense ?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-ghost-danger" aria-label="Supprimer"><i class="ti ti-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">Aucune dépense sur la période.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $depenses->links() }}</div>
    </div>
</div>
@endsection
