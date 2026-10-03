@extends('layouts.app')

@section('title', 'Comptabilité')

@php use App\Support\Activite; $r = $resume; @endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2 class="page-titre">Comptabilité</h2>
        <p class="text-secondary mb-0">Du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-end">
        <x-periode :debut="$debut" :fin="$fin" />
        <a href="{{ route('comptabilite.export', ['debut' => $debut->toDateString(), 'fin' => $fin->toDateString()]) }}" class="btn btn-sm btn-outline-success"><i class="ti ti-file-spreadsheet me-1"></i> Export Excel (CSV)</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Chiffre d'affaires" :valeur="Activite::fcfa($r['chiffre_affaires'])" :sous="$r['nombre_ventes'].' vente(s)'" icone="ti-cash" couleur="#2F9E44" /></div>
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Marge brute" :valeur="Activite::fcfa($r['marge_brute'])" :sous="$r['taux_marge'].' % du CA'" icone="ti-trending-up" couleur="#C98A1B" /></div>
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Dépenses" :valeur="Activite::fcfa($r['depenses'])" icone="ti-wallet" couleur="#D9480F" /></div>
    <div class="col-12 col-sm-6 col-lg-3"><x-kpi label="Bénéfice net" :valeur="Activite::fcfa($r['benefice_net'])" icone="ti-pig-money" :couleur="$r['benefice_net'] >= 0 ? '#2F9E44' : '#C92A2A'" :classe="$r['benefice_net'] >= 0 ? 'text-benefice' : 'text-perte'" /></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title">Compte de résultat simplifié</h3></div>
            <table class="table table-vcenter mb-0">
                <tbody>
                    <tr><td>Ventes</td><td class="text-end fw-bold">{{ Activite::fcfa($r['chiffre_affaires']) }}</td></tr>
                    <tr><td>− Coût d'achat des articles vendus</td><td class="text-end">{{ Activite::fcfa($r['cout_marchandises']) }}</td></tr>
                    <tr class="table-light"><td class="fw-bold">= Marge brute</td><td class="text-end fw-bold">{{ Activite::fcfa($r['marge_brute']) }}</td></tr>
                    <tr><td>− Dépenses de fonctionnement</td><td class="text-end">{{ Activite::fcfa($r['depenses']) }}</td></tr>
                    <tr class="table-light"><td class="fw-bold">= Bénéfice net</td><td class="text-end fw-bold fs-3 {{ $r['benefice_net'] >= 0 ? 'text-benefice' : 'text-perte' }}">{{ Activite::fcfa($r['benefice_net']) }}</td></tr>
                </tbody>
            </table>
            <div class="card-body border-top small text-secondary">
                <div class="d-flex justify-content-between"><span>Achats de marchandises (entrées)</span><span class="fw-semibold text-body">{{ Activite::fcfa($r['achats']) }}</span></div>
                <div class="d-flex justify-content-between"><span>Ventes à crédit à encaisser</span><span class="fw-semibold text-orange">{{ Activite::fcfa($r['ventes_credit']) }}</span></div>
                <div class="d-flex justify-content-between"><span>Trésorerie (encaissé − achats − dépenses)</span><span class="fw-semibold text-body">{{ Activite::fcfa($r['tresorerie']) }}</span></div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Par section</h3></div>
            <table class="table table-vcenter mb-0">
                <thead><tr><th>Section</th><th class="text-end">Ventes</th><th class="text-end">Marge</th><th class="text-end">Taux</th></tr></thead>
                <tbody>
                    @foreach ($sections as $s)
                        <tr>
                            <td><i class="ti {{ $s['icone'] }} me-1" style="color: {{ $s['couleur'] }}"></i>{{ $s['label'] }}</td>
                            <td class="text-end">{{ Activite::fcfa($s['ca']) }}</td>
                            <td class="text-end fw-semibold">{{ Activite::fcfa($s['marge']) }}</td>
                            <td class="text-end text-secondary">{{ $s['ca'] > 0 ? round($s['marge'] / $s['ca'] * 100) : 0 }} %</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Par mode de paiement</h3></div>
            <table class="table table-vcenter mb-0">
                <tbody>
                    @foreach ($modes as $m)
                        <tr><td>{{ $m['label'] }}</td><td class="text-secondary">{{ $m['nombre'] }} vente(s)</td><td class="text-end fw-semibold">{{ Activite::fcfa($m['total']) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Journal de caisse</h3>
        <div class="card-actions text-secondary small">100 dernières opérations — tout est dans l'export</div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter mb-0">
            <thead><tr><th>Date</th><th>Opération</th><th>Libellé</th><th class="text-end">Entrée</th><th class="text-end">Sortie</th></tr></thead>
            <tbody>
                @forelse ($journal as $l)
                    <tr>
                        <td class="text-nowrap">{{ $l['date']->format('d/m/Y') }}</td>
                        <td>{{ $l['type'] }}</td>
                        <td class="text-secondary">{{ $l['libelle'] }}</td>
                        <td class="text-end text-benefice">{{ $l['entree'] ? Activite::fcfa($l['entree']) : '' }}</td>
                        <td class="text-end text-perte">{{ $l['sortie'] ? Activite::fcfa($l['sortie']) : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Aucune opération sur la période.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
