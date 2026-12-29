@extends('layouts.app')

@section('title', 'Connexion')

@section('erreurs_en_ligne', '1')

@section('content')
<div class="row g-0 card overflow-hidden auth-carte">
    @include('auth._panneau', ['titre' => 'Content de vous revoir.'])
    <div class="col-md-7 d-flex align-items-center bg-white">
        <div class="w-100 p-4 p-md-5 auth-formulaire">
            <h1 class="page-titre mb-1">Connexion</h1>
            <p class="text-secondary mb-4">Gérants et vendeurs se connectent ici.</p>
            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="identifiant">Numéro de téléphone ou e-mail</label>
                    <input id="identifiant" type="text" name="identifiant" value="{{ old('identifiant') }}" class="form-control @error('identifiant') is-invalid @enderror" required autofocus autocomplete="username" placeholder="90 12 34 56">
                    @error('identifiant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mot de passe</label>
                    @include('auth._mot_de_passe', ['id' => 'password', 'autocomplete' => 'current-password'])
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <input type="hidden" name="remember" value="0">
                <label class="form-check mb-3">
                    <input type="checkbox" name="remember" value="1" class="form-check-input" checked>
                    <span class="form-check-label">Rester connecté sur cet appareil</span>
                </label>
                <button class="btn btn-primary btn-lg w-100">Se connecter</button>
                <p class="text-secondary small text-center mt-3 mb-0">
                    Mot de passe oublié ? Vendeur : demandez au gérant de le changer dans « Équipe ».
                    @if (config('app.contact_whatsapp'))
                        Gérant : <a href="https://wa.me/{{ config('app.contact_whatsapp') }}?text={{ rawurlencode('Bonjour, j\'ai oublié le mot de passe de ma boutique sur Boutique Quartier.') }}" target="_blank" rel="noopener">écrivez-nous sur WhatsApp</a>.
                    @endif
                </p>
            </form>
            @if (config('app.demo_actif'))
                <form method="POST" action="{{ route('demo') }}" class="mt-3">
                    @csrf
                    <button class="btn btn-outline-secondary w-100"><i class="ti ti-player-play me-1"></i> Essayer la démo sans compte</button>
                </form>
            @endif
            <p class="text-center mt-4 mb-0">
                Pas encore de boutique ? <a href="{{ route('register') }}" class="fw-semibold">Créer ma boutique</a>
            </p>
        </div>
    </div>
</div>
@endsection
