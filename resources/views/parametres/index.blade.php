@extends('layouts.app')

@section('title', 'Paramètres')

@section('erreurs_en_ligne', '1')

@section('content')
<h2 class="page-titre mb-4">Paramètres</h2>

<div class="row g-3">
    @if (auth()->user()->isGerant())
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title"><i class="ti ti-building-store me-1"></i> Ma boutique</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('parametres.boutique') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="b-nom">Nom du commerce</label>
                            <input id="b-nom" type="text" name="nom" value="{{ old('nom', $boutique->nom) }}" class="form-control @error('nom') is-invalid @enderror" required>
                            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="b-type">Type d'activité</label>
                            <select id="b-type" name="type_activite" class="form-select">
                                @foreach ($types as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected(old('type_activite', $boutique->type_activite) === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="b-adr">Adresse</label>
                            <input id="b-adr" type="text" name="adresse" value="{{ old('adresse', $boutique->adresse) }}" class="form-control" placeholder="Quartier, ville (ex. : Agoè, Lomé)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="b-tel">Téléphone affiché sur les reçus</label>
                            <input id="b-tel" type="tel" inputmode="tel" name="telephone" value="{{ old('telephone', $boutique->telephone) }}" class="form-control" placeholder="+228 90 12 34 56">
                        </div>
                        <button class="btn btn-primary w-100">Enregistrer la boutique</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title"><i class="ti ti-user me-1"></i> Mon compte</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('parametres.compte') }}" novalidate>
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="c-nom">Votre nom</label>
                        <input id="c-nom" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="c-tel">Numéro de connexion</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">+228</span>
                            <input id="c-tel" type="tel" inputmode="tel" name="telephone" value="{{ old('telephone', \App\Support\Telephone::afficher(auth()->user()->telephone)) }}" class="form-control @error('telephone') is-invalid @enderror" placeholder="90 12 34 56">
                            @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="c-email">E-mail <span class="text-secondary">(facultatif)</span></label>
                        <input id="c-email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <fieldset class="border rounded-3 p-3 mb-3">
                        <legend class="float-none w-auto px-2 fs-5 mb-0">Changer de mot de passe</legend>
                        <div class="mb-2">
                            <label class="form-label" for="c-actuel">Mot de passe actuel</label>
                            <input id="c-actuel" type="password" name="mot_de_passe_actuel" class="form-control @error('mot_de_passe_actuel') is-invalid @enderror" autocomplete="current-password">
                            @error('mot_de_passe_actuel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="c-nouveau">Nouveau mot de passe</label>
                            @include('auth._mot_de_passe', ['id' => 'c-nouveau', 'name' => 'nouveau_mot_de_passe', 'autocomplete' => 'new-password', 'placeholder' => 'Laissez vide pour garder l\'actuel', 'requis' => false])
                            @error('nouveau_mot_de_passe')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </fieldset>
                    <button class="btn btn-primary w-100">Enregistrer mon compte</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
