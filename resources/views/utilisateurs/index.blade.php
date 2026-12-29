@extends('layouts.app')

@section('title', 'Équipe')

@section('erreurs_en_ligne', '1')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h2 class="page-titre">Équipe de la boutique</h2>
        <div class="text-secondary">Ajoutez vos vendeurs : ils encaissent, sans voir vos marges ni vos dépenses.</div>
    </div>
</div>

@if (session('identifiants'))
    @php $id = session('identifiants'); @endphp
    <div class="card border-success mb-3">
        <div class="card-body">
            <h3 class="card-title mb-2"><i class="ti ti-key text-success me-1"></i> À donner à {{ $id['nom'] }}</h3>
            <div class="row g-2">
                <div class="col-sm-6"><div class="text-secondary small">Se connecter avec</div><div class="fs-3 fw-bold">{{ $id['identifiant'] }}</div></div>
                <div class="col-sm-6"><div class="text-secondary small">Mot de passe</div><div class="fs-3 fw-bold font-monospace">{{ $id['mot_de_passe'] }}</div></div>
            </div>
            <p class="text-secondary small mt-2 mb-0">Notez-les maintenant : le mot de passe ne sera plus affiché. Adresse de connexion : {{ route('login') }}</p>
        </div>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="ti ti-user-plus me-1"></i> Ajouter un vendeur</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('utilisateurs.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="u-nom">Nom du vendeur</label>
                        <input id="u-nom" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required placeholder="Ex. : Koffi Agbo">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="u-tel">Son numéro de téléphone</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">+228</span>
                            <input id="u-tel" type="tel" inputmode="tel" name="telephone" value="{{ old('telephone') }}" class="form-control @error('telephone') is-invalid @enderror" placeholder="90 12 34 56">
                            @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <small class="form-hint">Il s'en servira pour se connecter.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="u-pass">Mot de passe</label>
                        <div class="input-group has-validation">
                            <input id="u-pass" type="text" name="password" value="{{ \App\Http\Controllers\UtilisateurController::motDePasseSimple() }}" class="form-control font-monospace @error('password') is-invalid @enderror" required minlength="6" autocomplete="off">
                            <button type="button" class="btn btn-outline-secondary" id="u-generer" title="Proposer un autre mot de passe"><i class="ti ti-refresh"></i></button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <small class="form-hint">Déjà proposé pour vous. Vous pouvez le changer (6 caractères minimum).</small>
                    </div>
                    <details class="mb-3" @if ($errors->has('email') || old('email')) open @endif>
                        <summary class="text-secondary small">Ajouter un e-mail (facultatif)</summary>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control mt-2 @error('email') is-invalid @enderror" placeholder="vendeur@exemple.com" aria-label="E-mail du vendeur">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </details>
                    <button class="btn btn-primary w-100"><i class="ti ti-user-plus me-1"></i> Ajouter à l'équipe</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="list-group list-group-flush">
                @foreach ($utilisateurs as $u)
                    <div class="list-group-item">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span class="avatar {{ $u->isGerant() ? 'bg-yellow-lt' : 'bg-blue-lt' }}">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                            <div class="flex-fill min-w-0">
                                <div class="fw-semibold">{{ $u->name }} <span class="badge {{ $u->isGerant() ? 'bg-yellow-lt' : 'bg-blue-lt' }} ms-1">{{ $u->isGerant() ? 'Gérant' : 'Vendeur' }}</span></div>
                                <div class="text-secondary small text-truncate">{{ $u->identifiant() }}</div>
                            </div>
                            @if (! $u->isGerant())
                                <div class="d-flex gap-2">
                                    <form action="{{ route('utilisateurs.reinitialiser', $u) }}" method="POST" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Créer un nouveau mot de passe pour '.$u->name.' ? L\'ancien ne marchera plus.') }});">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-secondary" title="Nouveau mot de passe"><i class="ti ti-key"></i><span class="d-none d-sm-inline ms-1">Mot de passe</span></button>
                                    </form>
                                    <form action="{{ route('utilisateurs.destroy', $u) }}" method="POST" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Retirer '.$u->name.' ? Il ne pourra plus se connecter ; ses ventes restent dans les comptes.') }});">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Retirer"><i class="ti ti-user-minus"></i><span class="d-none d-sm-inline ms-1">Retirer</span></button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
                @if ($utilisateurs->count() === 1)
                    <div class="list-group-item text-secondary">Pas encore de vendeur. Si vous tenez la caisse vous-même, vous n'en avez pas besoin.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('u-generer')?.addEventListener('click', function () {
    const lettres = 'abcdefghjkmnpqrstuvwxyz';
    let mot = '';
    for (let i = 0; i < 4; i++) mot += lettres[Math.floor(Math.random() * lettres.length)];
    document.getElementById('u-pass').value = mot + (10 + Math.floor(Math.random() * 90));
});
</script>
@endpush
