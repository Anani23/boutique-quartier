@extends('layouts.app')

@section('title', 'Inscrire ma boutique')

@section('content')
<div class="row g-0 card overflow-hidden my-4" style="min-height: 70vh;">
    @include('auth._panneau', ['titre' => config('abonnement.essai_jours').' jours d\'essai gratuit, sans carte bancaire.'])
    <div class="col-md-7 d-flex align-items-center bg-white">
        <div class="w-100 p-4 p-md-5">
            <h1 class="page-titre mb-4">Inscrire ma boutique</h1>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <h3 class="text-secondary fs-5 mb-3">Votre commerce</h3>
                <div class="mb-3">
                    <label class="form-label" for="r-nom">Nom du commerce</label>
                    <input id="r-nom" type="text" name="boutique_nom" value="{{ old('boutique_nom') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <span class="form-label d-block">Type d'activité</span>
                    <div class="row g-2">
                        @foreach ($types as $cle => $libelle)
                            <div class="col-sm-6">
                                <label class="form-selectgroup-item w-100">
                                    <input type="radio" name="type_activite" value="{{ $cle }}" class="form-selectgroup-input" @checked(old('type_activite', 'mixte') === $cle) required>
                                    <span class="form-selectgroup-label d-block text-start py-2">{{ $libelle }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <small class="form-hint">Les sections et catégories adaptées seront créées automatiquement. Vous pourrez les modifier.</small>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label" for="r-adr">Adresse <span class="text-secondary">(facultatif)</span></label>
                        <input id="r-adr" type="text" name="boutique_adresse" value="{{ old('boutique_adresse') }}" class="form-control" placeholder="Quartier, ville">
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label" for="r-tel">Téléphone / WhatsApp</label>
                        <input id="r-tel" type="tel" name="boutique_telephone" value="{{ old('boutique_telephone') }}" class="form-control" placeholder="+228 …">
                    </div>
                </div>

                <h3 class="text-secondary fs-5 mt-2 mb-3">Votre compte gérant</h3>
                <div class="mb-3">
                    <label class="form-label" for="r-name">Nom complet</label>
                    <input id="r-name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autocomplete="name">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="r-email">E-mail</label>
                    <input id="r-email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autocomplete="email">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="r-pass">Mot de passe <span class="text-secondary">(8 caractères min.)</span></label>
                        <input id="r-pass" type="password" name="password" class="form-control" required autocomplete="new-password">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="r-pass2">Confirmer</label>
                        <input id="r-pass2" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>
                </div>
                <button class="btn btn-primary w-100">Créer ma boutique</button>
            </form>
            <p class="text-center mt-3 mb-0">
                Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
