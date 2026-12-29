@extends('layouts.app')

@section('title', 'Console plateforme')

@section('content')
<h2 class="page-titre mb-1">Console plateforme</h2>
<p class="text-secondary mb-4">Toutes les boutiques inscrites sur Boutique Quartier. Après un paiement Mobile Money reçu sur WhatsApp, activez l'abonnement ici.</p>

<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-lg"><x-kpi label="Boutiques" :valeur="$stats['total']" icone="ti-building-store" /></div>
    <div class="col-12 col-sm-6 col-lg"><x-kpi label="En essai" :valeur="$stats['essai']" icone="ti-hourglass" couleur="#1971C2" /></div>
    <div class="col-12 col-sm-6 col-lg"><x-kpi label="Abonnées" :valeur="$stats['actif']" icone="ti-crown" couleur="#2F9E44" /></div>
    <div class="col-12 col-sm-6 col-lg"><x-kpi label="Expirées" :valeur="$stats['expire']" icone="ti-clock-off" couleur="#C92A2A" /></div>
    <div class="col-12 col-lg"><x-kpi label="Encaissé ce mois" :valeur="\App\Support\Activite::fcfa($stats['revenus_mois'])" icone="ti-cash" couleur="#C98A1B" /></div>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <label class="visually-hidden" for="a-q">Rechercher</label>
    <input id="a-q" type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width: 260px;" placeholder="Nom de la boutique">
    <label class="visually-hidden" for="a-statut">Statut</label>
    <select id="a-statut" name="statut" class="form-select" style="max-width: 180px;">
        <option value="">Tous les statuts</option>
        @foreach (['essai' => 'Essai', 'actif' => 'Actif', 'expire' => 'Expiré'] as $k => $v)
            <option value="{{ $k }}" @selected(request('statut') === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filtrer</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter mb-0">
            <thead><tr><th>N°</th><th>Boutique</th><th>Gérant</th><th>Activité</th><th>Utilisation</th><th>Abonnement</th><th>Activer</th></tr></thead>
            <tbody>
                @forelse ($boutiques as $b)
                    @php $g = $b->users->first(); @endphp
                    <tr>
                        <td class="text-secondary">{{ $b->id }}</td>
                        <td><div class="fw-semibold">{{ $b->nom }}</div><small class="text-secondary">Inscrite le {{ $b->created_at->format('d/m/Y') }} · {{ $b->telephone ?: 'sans téléphone' }}</small></td>
                        <td>{{ $g?->name }}<br><small class="text-secondary">{{ $g?->identifiant() }}</small></td>
                        <td class="small">{{ \App\Support\Activite::TYPES[$b->type_activite] ?? $b->type_activite }}</td>
                        <td class="small text-secondary">{{ $b->produits_count }} produits<br>{{ $b->ventes_count }} ventes · {{ $b->users_count }} utilisateur(s)</td>
                        <td>
                            @if ($b->accesActif() && $b->abonnement_statut === 'actif')
                                <span class="badge bg-green-lt">Actif</span><br><small class="text-secondary">→ {{ $b->abonnement_expire_le->format('d/m/Y') }}</small>
                            @elseif ($b->accesActif())
                                <span class="badge bg-blue-lt">Essai</span><br><small class="text-secondary">→ {{ $b->essai_expire_le?->format('d/m/Y') }}</small>
                            @else
                                <span class="badge bg-red-lt">Expiré</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.prolonger', $b) }}" class="d-flex gap-1 align-items-center">
                                @csrf
                                <label class="visually-hidden" for="plan-{{ $b->id }}">Formule</label>
                                <select id="plan-{{ $b->id }}" name="plan" class="form-select form-select-sm" style="width: 120px;">
                                    <option value="mensuel">+1 mois</option>
                                    <option value="annuel">+1 an</option>
                                    <option value="essai7">Essai +7 j</option>
                                </select>
                                <label class="form-check mb-0 small" title="Enregistrer le paiement reçu">
                                    <input type="checkbox" class="form-check-input" name="encaisse" value="1" checked>
                                    <span class="form-check-label">payé</span>
                                </label>
                                <button class="btn btn-sm btn-primary" onclick="return confirm('Activer pour « {{ addslashes($b->nom) }} » ?')">OK</button>
                            </form>
                            <form method="POST" action="{{ route('admin.mot-de-passe', $b) }}" class="mt-1" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Créer un nouveau mot de passe pour le gérant de « '.$b->nom.' » ?') }});">
                                @csrf
                                <button class="btn btn-sm btn-link px-0"><i class="ti ti-key me-1"></i>Nouveau mot de passe gérant</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Aucune boutique.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $boutiques->links() }}</div>
@endsection
