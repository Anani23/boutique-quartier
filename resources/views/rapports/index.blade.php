@extends('layouts.app')

@section('title', 'Statistiques')

@php use App\Support\Activite; $r = $resume; @endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2 class="page-titre">Statistiques</h2>
        <p class="text-secondary mb-0">Du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</p>
    </div>
    <x-periode :debut="$debut" :fin="$fin" />
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Chiffre d'affaires" :valeur="Activite::fcfa($r['chiffre_affaires'])" icone="ti-cash" couleur="#2F9E44" /></div>
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Nombre de ventes" :valeur="$r['nombre_ventes']" icone="ti-receipt" /></div>
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Panier moyen" :valeur="Activite::fcfa($r['panier_moyen'])" icone="ti-shopping-bag" couleur="#7048E8" /></div>
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Taux de marge" :valeur="$r['taux_marge'].' %'" icone="ti-percentage" couleur="#C98A1B" /></div>
</div>

<div class="card mb-3">
    <div class="card-header"><h3 class="card-title">Évolution jour par jour</h3></div>
    <div class="card-body"><x-graphique :serie="$serie" :hauteur="200" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Produits les plus vendus</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter mb-0">
                    <thead><tr><th>Produit</th><th>Section</th><th class="text-end">Qté</th><th class="text-end">Ventes</th><th class="text-end">Marge</th></tr></thead>
                    <tbody>
                        @forelse ($meilleursProduits as $p)
                            <tr>
                                <td class="fw-semibold">{{ $p->nom_produit }}</td>
                                <td class="text-secondary">{{ Activite::labelSection($p->section) }}</td>
                                <td class="text-end">{{ $p->total_quantite }}</td>
                                <td class="text-end">{{ Activite::fcfa($p->total_montant) }}</td>
                                <td class="text-end fw-semibold">{{ Activite::fcfa($p->total_marge) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-4">Aucune donnée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Ventes par section</h3></div>
            <div class="card-body">
                @php $tot = max(1, $sections->sum('ca')); @endphp
                @foreach ($sections as $s)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold"><i class="ti {{ $s['icone'] }} me-1" style="color: {{ $s['couleur'] }}"></i>{{ $s['label'] }}</span>
                            <span>{{ Activite::fcfa($s['ca']) }} <span class="text-secondary">· {{ round($s['ca'] / $tot * 100) }} %</span></span>
                        </div>
                        <div class="progress progress-sm"><div class="progress-bar" style="width: {{ round($s['ca'] / $tot * 100) }}%; background: {{ $s['couleur'] }}" role="progressbar" aria-label="{{ $s['label'] }}"></div></div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Modes de paiement</h3></div>
            <div class="list-group list-group-flush">
                @foreach ($modes as $m)
                    <div class="list-group-item d-flex justify-content-between"><span>{{ $m['label'] }}</span><span class="fw-semibold">{{ Activite::fcfa($m['total']) }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
