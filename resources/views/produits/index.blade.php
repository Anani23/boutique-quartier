@extends('layouts.app')

@section('title', 'Produits')

@section('content')
@php use App\Support\Activite; @endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="page-titre">Produits</h2>
    @if (auth()->user()->isGerant())
        <div class="d-flex gap-2">
            <a href="{{ route('approvisionnements.create') }}" class="btn btn-outline-primary"><i class="ti ti-truck-delivery me-1"></i> Entrée de marchandises</a>
            <a href="{{ route('produits.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Ajouter un produit</a>
        </div>
    @endif
</div>

@if (auth()->user()->isGerant())
    <div class="row g-3 mb-3">
        <div class="col-sm-6"><x-kpi label="Valeur du stock (prix d'achat)" :valeur="Activite::fcfa($valeurStock->achat)" icone="ti-building-warehouse" /></div>
        <div class="col-sm-6"><x-kpi label="Valeur du stock (prix de vente)" :valeur="Activite::fcfa($valeurStock->vente)" :sous="'Marge potentielle '.Activite::fcfa($valeurStock->vente - $valeurStock->achat)" icone="ti-tag" couleur="#C98A1B" /></div>
    </div>
@endif

<form method="GET" class="d-flex flex-wrap gap-2 mb-3 align-items-center">
    <div class="btn-group" role="group" aria-label="Section">
        <a href="{{ route('produits.index', request()->except('section', 'page')) }}" class="btn {{ request('section') ? 'btn-outline-secondary' : 'btn-primary' }}">Toutes</a>
        @foreach ($sections as $cle => $sec)
            @continue($cle === 'autre')
            <a href="{{ route('produits.index', array_merge(request()->except('page'), ['section' => $cle])) }}" class="btn {{ request('section') === $cle ? 'btn-primary' : 'btn-outline-secondary' }}"><i class="ti {{ $sec['icone'] }} me-1"></i>{{ $sec['label'] }}</a>
        @endforeach
    </div>
    @if (request('section'))<input type="hidden" name="section" value="{{ request('section') }}">@endif
    <label class="visually-hidden" for="q">Rechercher</label>
    <input id="q" type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width: 280px;" placeholder="Rechercher un produit...">
    <label class="form-check mb-0 ms-1">
        <input class="form-check-input" type="checkbox" name="alerte" value="1" @checked(request('alerte')) onchange="this.form.submit()">
        <span class="form-check-label">Stock bas uniquement</span>
    </label>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter mb-0">
            <thead>
                <tr>
                    <th></th>
                    <th>Produit</th>
                    <th>Section / catégorie</th>
                    @if (auth()->user()->isGerant())<th class="text-end">Achat</th>@endif
                    <th class="text-end">Vente</th>
                    <th>Stock</th>
                    <th>QR</th>
                    @if (auth()->user()->isGerant())<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse ($produits as $produit)
                    @php $sec = Activite::section($produit->section); @endphp
                    <tr>
                        <td style="width: 60px;">
                            @if ($produit->image_url)
                                <img src="{{ $produit->image_url }}" alt="" class="vignette" loading="lazy">
                            @else
                                <span class="vignette" style="background: {{ $sec['couleur'] }}14; color: {{ $sec['couleur'] }};"><i class="ti {{ $sec['icone'] }}"></i></span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $produit->nom }}</td>
                        <td><span class="text-secondary">{{ $sec['label'] }}</span> · {{ $produit->categorie->nom ?? '—' }}</td>
                        @if (auth()->user()->isGerant())<td class="text-end text-secondary text-nowrap">{{ Activite::fcfa($produit->prix_achat) }}</td>@endif
                        <td class="text-end fw-bold text-nowrap">{{ Activite::fcfa($produit->prix_vente) }}</td>
                        <td>
                            @if (! $produit->suivi_stock)
                                <span class="badge bg-secondary-lt">À la demande</span>
                            @elseif ($produit->quantite_stock == 0)
                                <span class="badge bg-red-lt">Rupture</span>
                            @else
                                <span class="badge {{ $produit->en_rupture ? 'bg-orange-lt' : 'bg-green-lt' }}">{{ $produit->quantite_stock }}</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-secondary" aria-label="QR code de {{ $produit->nom }}"
                                    data-bs-toggle="modal" data-bs-target="#modal-qr"
                                    data-code="{{ $produit->code_qr }}" data-nom="{{ $produit->nom }}">
                                <i class="ti ti-qrcode"></i>
                            </button>
                        </td>
                        @if (auth()->user()->isGerant())
                            <td class="text-end text-nowrap">
                                <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" aria-label="Supprimer"><i class="ti ti-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Aucun produit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $produits->links() }}</div>

<div class="modal modal-blur fade" id="modal-qr" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-qr-titre">QR produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="modal-qr-canvas" class="d-inline-block"></div>
                <p class="text-secondary mt-3 mb-0">À scanner depuis "Nouvelle vente" pour ajouter ce produit au panier.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.getElementById('modal-qr').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const qrCanvas = document.getElementById('modal-qr-canvas');
        document.getElementById('modal-qr-titre').textContent = btn.dataset.nom;
        qrCanvas.innerHTML = '';
        new QRCode(qrCanvas, {
            text: btn.dataset.code,
            width: 200,
            height: 200,
        });
    });
</script>
@endpush
