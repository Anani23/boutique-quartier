@extends('layouts.app')

@section('title', 'Créer ma boutique')

@php
    $icones = ['epicerie' => 'ti-basket', 'bar' => 'ti-beer', 'restaurant' => 'ti-tools-kitchen-2', 'mixte' => 'ti-building-store'];
    $courts = ['epicerie' => 'Épicerie / alimentation', 'bar' => 'Bar / buvette / maquis', 'restaurant' => 'Restaurant / fast-food', 'mixte' => 'Bar-restaurant + alimentation'];
@endphp

@section('erreurs_en_ligne', '1')

@section('content')
<div class="row g-0 card overflow-hidden auth-carte">
    @include('auth._panneau', ['titre' => config('abonnement.essai_jours').' jours d\'essai gratuit, sans carte bancaire.'])
    <div class="col-md-7 d-flex align-items-center bg-white">
        <div class="w-100 p-4 p-md-5 auth-formulaire">
            <h1 class="page-titre mb-1">Créer ma boutique</h1>
            <p class="text-secondary mb-4">Une minute suffit. Vous pourrez tout modifier ensuite.</p>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="r-nom">Nom de votre commerce</label>
                    <input id="r-nom" type="text" name="boutique_nom" value="{{ old('boutique_nom') }}" class="form-control @error('boutique_nom') is-invalid @enderror" required autofocus placeholder="Ex. : Maquis Chez Ama">
                    @error('boutique_nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <span class="form-label d-block">Vous vendez surtout…</span>
                    <div class="row g-2 choix-activite">
                        @foreach ($types as $cle => $libelle)
                            <div class="col-6">
                                <label class="form-selectgroup-item w-100 h-100">
                                    <input type="radio" name="type_activite" value="{{ $cle }}" class="form-selectgroup-input" @checked(old('type_activite', 'mixte') === $cle) required>
                                    <span class="form-selectgroup-label d-flex flex-column align-items-center justify-content-center gap-1 h-100 py-3">
                                        <i class="ti {{ $icones[$cle] ?? 'ti-box' }} fs-1"></i>
                                        <span class="small fw-semibold">{{ $courts[$cle] ?? $libelle }}</span>
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <small class="form-hint">Les rayons et catégories adaptés sont créés pour vous.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="r-name">Votre nom</label>
                    <input id="r-name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autocomplete="name" placeholder="Ex. : Ama Mensah">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="r-tel">Numéro de téléphone (WhatsApp)</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text">+228</span>
                        <input id="r-tel" type="tel" inputmode="tel" name="telephone" value="{{ old('telephone') }}" class="form-control @error('telephone') is-invalid @enderror" required autocomplete="tel-national" placeholder="90 12 34 56">
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <small class="form-hint">C'est avec ce numéro que vous vous connecterez.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="r-pass">Choisissez un mot de passe</label>
                    @include('auth._mot_de_passe', ['id' => 'r-pass', 'autocomplete' => 'new-password', 'minlength' => 6, 'placeholder' => '6 caractères minimum'])
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <details class="mb-3" @if ($errors->has('email') || old('email')) open @endif>
                    <summary class="text-secondary small">Ajouter un e-mail (facultatif)</summary>
                    <div class="mt-2">
                        <input id="r-email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" placeholder="vous@exemple.com" aria-label="E-mail">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="form-hint">Vous pourrez aussi vous connecter avec.</small>
                    </div>
                </details>

                <button class="btn btn-primary btn-lg w-100"><i class="ti ti-rocket me-1"></i> Créer ma boutique</button>
                <p class="text-secondary small text-center mt-2 mb-0">Gratuit pendant {{ config('abonnement.essai_jours') }} jours. Aucun paiement demandé.</p>
            </form>

            <p class="text-center mt-4 mb-0">
                Déjà inscrit ? <a href="{{ route('login') }}" class="fw-semibold">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
