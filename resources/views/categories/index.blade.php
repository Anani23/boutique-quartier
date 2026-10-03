@extends('layouts.app')

@section('title', 'Catégories & sections')

@section('content')
<h2 class="page-titre mb-1">Catégories & sections</h2>
<p class="text-secondary mb-4">Chaque catégorie appartient à une section (Boissons, Restaurant, Alimentation…). Les sections organisent la caisse et les statistiques.</p>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ajouter une catégorie</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="c-nom">Nom</label>
                        <input id="c-nom" type="text" name="nom" class="form-control" placeholder="Ex. : Bières, Plats du jour…" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="c-section">Section</label>
                        <select id="c-section" name="section" class="form-select">
                            @foreach ($sections as $cle => $s)
                                <option value="{{ $cle }}">{{ $s['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        @foreach ($sections as $cle => $s)
            @php $liste = $categories->get($cle, collect()); @endphp
            @continue($liste->isEmpty() && $cle === 'autre')
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="ti {{ $s['icone'] }} me-2" style="color: {{ $s['couleur'] }}"></i>{{ $s['label'] }}</h3>
                    <div class="card-actions text-secondary small">{{ $liste->count() }} catégorie(s)</div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($liste as $cat)
                        <div class="list-group-item">
                            <form method="POST" action="{{ route('categories.update', $cat) }}" class="row g-2 align-items-center">
                                @csrf @method('PUT')
                                <div class="col-sm-5"><input type="text" name="nom" value="{{ $cat->nom }}" class="form-control form-control-sm" aria-label="Nom de la catégorie" required></div>
                                <div class="col-sm-3">
                                    <select name="section" class="form-select form-select-sm" aria-label="Section">
                                        @foreach ($sections as $k => $sec)
                                            <option value="{{ $k }}" @selected($cat->section === $k)>{{ $sec['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-2 text-secondary small">{{ $cat->produits_count }} produit(s)</div>
                                <div class="col-sm-2 text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary" aria-label="Enregistrer"><i class="ti ti-device-floppy"></i></button>
                                    <button class="btn btn-sm btn-outline-danger" form="suppr-{{ $cat->id }}" aria-label="Supprimer"><i class="ti ti-trash"></i></button>
                                </div>
                            </form>
                            <form id="suppr-{{ $cat->id }}" action="{{ route('categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ? Ses produits resteront, sans catégorie.');">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    @empty
                        <div class="list-group-item text-secondary">Aucune catégorie dans cette section.</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
