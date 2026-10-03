@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="row g-0 card overflow-hidden my-4" style="min-height: 70vh;">
    @include('auth._panneau', ['titre' => 'Content de vous revoir.'])
    <div class="col-md-7 d-flex align-items-center bg-white">
        <div class="w-100 p-4 p-md-5" style="max-width: 480px; margin: 0 auto;">
            <h1 class="page-titre mb-4">Connexion</h1>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="email">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                </div>
                <label class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input">
                    <span class="form-check-label">Se souvenir de moi</span>
                </label>
                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
            @if (config('app.demo_actif'))
                <form method="POST" action="{{ route('demo') }}" class="mt-2">
                    @csrf
                    <button class="btn btn-outline-secondary w-100"><i class="ti ti-player-play me-1"></i> Essayer la démo sans compte</button>
                </form>
            @endif
            <p class="text-center mt-4 mb-0">
                Pas encore de boutique ? <a href="{{ route('register') }}">Inscrire ma boutique</a>
            </p>
        </div>
    </div>
</div>
@endsection
