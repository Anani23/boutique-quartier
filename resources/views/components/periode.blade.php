@props(['debut', 'fin', 'action' => null])
<form method="GET" action="{{ $action }}" class="d-flex flex-wrap gap-2 align-items-end">
    <div class="btn-group" role="group" aria-label="Période rapide">
        @foreach (['jour' => "Aujourd'hui", 'semaine' => 'Semaine', 'mois' => 'Mois', 'mois_dernier' => 'Mois dernier', 'annee' => 'Année'] as $cle => $libelle)
            <a href="?periode={{ $cle }}" class="btn btn-sm {{ request('periode', request()->hasAny(['debut', 'fin']) ? null : 'mois') === $cle ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $libelle }}</a>
        @endforeach
    </div>
    <div>
        <label class="form-label small mb-1" for="p-debut">Du</label>
        <input id="p-debut" type="date" name="debut" value="{{ $debut->toDateString() }}" class="form-control form-control-sm">
    </div>
    <div>
        <label class="form-label small mb-1" for="p-fin">Au</label>
        <input id="p-fin" type="date" name="fin" value="{{ $fin->toDateString() }}" class="form-control form-control-sm">
    </div>
    <button class="btn btn-sm btn-outline-primary">Appliquer</button>
</form>
