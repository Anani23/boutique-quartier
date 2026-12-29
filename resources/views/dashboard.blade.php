@extends('layouts.app')

@section('title', 'Tableau de bord')

@php use App\Support\Activite; @endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="text-secondary small">{{ ucfirst(now()->locale('fr')->isoFormat('dddd D MMMM YYYY')) }}</div>
        <h2 class="page-titre">Bonjour {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h2>
    </div>
    <div class="d-flex gap-2 flex-wrap w-100 w-md-auto actions-accueil">
        <a href="{{ route('ventes.create') }}" class="btn btn-success btn-lg"><i class="ti ti-cash-register me-1"></i> Nouvelle vente</a>
        @if ($voitFinances)
            <a href="{{ route('approvisionnements.create') }}" class="btn btn-outline-primary btn-lg"><i class="ti ti-truck-delivery me-1"></i> Entrée de marchandises</a>
        @endif
    </div>
</div>

@if ($demarrage)
    <div class="card mb-3 border-primary">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="ti ti-rocket me-1 text-primary"></i> Bien démarrer</h3>
                <div class="text-secondary small">{{ $demarrage['faites'] }} étape(s) sur {{ $demarrage['total'] }}</div>
            </div>
            <div class="card-actions">
                <form method="POST" action="{{ route('parametres.demarrage.masquer') }}">
                    @csrf
                    <button class="btn btn-sm btn-ghost-secondary">Masquer</button>
                </form>
            </div>
        </div>
        <div class="progress progress-sm rounded-0">
            <div class="progress-bar" style="width: {{ round($demarrage['faites'] / $demarrage['total'] * 100) }}%" role="progressbar" aria-label="Progression"></div>
        </div>
        <div class="card-body py-2">
            @foreach ($demarrage['etapes'] as $i => $etape)
                <div class="etape {{ $etape['fait'] ? 'faite' : '' }}">
                    <span class="rond">@if ($etape['fait'])<i class="ti ti-check"></i>@else{{ $i + 1 }}@endif</span>
                    <div class="flex-fill">
                        <div class="etape-titre fw-semibold">{{ $etape['titre'] }}</div>
                        @unless ($etape['fait'])<div class="text-secondary small">{{ $etape['texte'] }}</div>@endunless
                    </div>
                    @if (! $etape['fait'] && $etape['lien'])
                        <a href="{{ $etape['lien'] }}" class="btn btn-sm btn-primary flex-shrink-0">{{ $etape['bouton'] }}</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <x-kpi label="Ventes du jour" :valeur="Activite::fcfa($resumeJour['chiffre_affaires'])" :sous="$resumeJour['nombre_ventes'].' ticket(s)'" icone="ti-cash" couleur="#2F9E44" />
    </div>
    <div class="col-6 col-lg-3">
        <x-kpi label="Ventes du mois" :valeur="Activite::fcfa($resumeMois['chiffre_affaires'])" :sous="'Panier moyen '.Activite::fcfa($resumeMois['panier_moyen'])" icone="ti-calendar-stats" />
    </div>
    @if ($voitFinances)
        <div class="col-6 col-lg-3">
            <x-kpi label="Marge du mois" :valeur="Activite::fcfa($resumeMois['marge_brute'])" :sous="$resumeMois['taux_marge'].' % du chiffre d\'affaires'" icone="ti-trending-up" couleur="#C98A1B" />
        </div>
        <div class="col-6 col-lg-3">
            <x-kpi label="Bénéfice net du mois" :valeur="Activite::fcfa($resumeMois['benefice_net'])" :sous="'après '.Activite::fcfa($resumeMois['depenses']).' de dépenses'" icone="ti-pig-money" :couleur="$resumeMois['benefice_net'] >= 0 ? '#2F9E44' : '#C92A2A'" :classe="$resumeMois['benefice_net'] >= 0 ? 'text-benefice' : 'text-perte'" />
        </div>
    @else
        <div class="col-6 col-lg-3">
            <x-kpi label="Alertes de stock" :valeur="$produitsEnRupture->count()" sous="produit(s) à réapprovisionner" icone="ti-alert-triangle" couleur="#D9480F" />
        </div>
    @endif
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Les 14 derniers jours</h3></div>
            <div class="card-body">
                <x-graphique :serie="$serie" :avec-marge="$voitFinances" />
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Aujourd'hui par section</h3></div>
            <div class="card-body">
                @php $totalJour = max(1, $sectionsJour->sum('ca')); @endphp
                @foreach ($sectionsJour as $s)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold"><i class="ti {{ $s['icone'] }} me-1" style="color: {{ $s['couleur'] }}"></i>{{ $s['label'] }}</span>
                            <span class="fw-bold">{{ Activite::fcfa($s['ca']) }}</span>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar" style="width: {{ round($s['ca'] / $totalJour * 100) }}%; background: {{ $s['couleur'] }}" role="progressbar" aria-label="{{ $s['label'] }}"></div>
                        </div>
                    </div>
                @endforeach
                @if ($sectionsJour->sum('ca') == 0)
                    <p class="text-secondary mb-0">Pas encore de vente aujourd'hui.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-alert-triangle text-orange me-1"></i> Stock à surveiller</h3>
                <div class="card-actions"><a href="{{ route('produits.index', ['alerte' => 1]) }}">Tout voir</a></div>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($produitsEnRupture as $produit)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $produit->nom }}</span>
                        <span class="badge {{ $produit->quantite_stock == 0 ? 'bg-red-lt' : 'bg-orange-lt' }}">
                            {{ $produit->quantite_stock == 0 ? 'Rupture' : $produit->quantite_stock.' restant(s)' }}
                        </span>
                    </div>
                @empty
                    <div class="list-group-item text-secondary">Tout est en stock.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-receipt me-1"></i> Dernières ventes</h3>
                <div class="card-actions"><a href="{{ route('ventes.index') }}">Historique</a></div>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($dernieresVentes as $vente)
                    <a href="{{ route('ventes.show', $vente) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span>
                            <span class="fw-semibold">{{ $vente->created_at->format('H:i') }}</span>
                            <span class="text-secondary"> · {{ $vente->table_client ?: $vente->vendeur->name }} · {{ Activite::MODES_PAIEMENT[$vente->mode_paiement] ?? $vente->mode_paiement }}</span>
                        </span>
                        <span class="fw-bold">{{ Activite::fcfa($vente->total) }}</span>
                    </a>
                @empty
                    <div class="list-group-item text-secondary">Aucune vente pour le moment.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
