<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#16233F">
    <title>@yield('title', 'Boutique Quartier') · Boutique Quartier</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/css/tabler.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.48.0/dist/tabler-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tblr-primary: #1F3A6E;
            --tblr-primary-rgb: 31, 58, 110;
            --tblr-font-sans-serif: 'Manrope', system-ui, sans-serif;
            --bq-or: #C98A1B;
            --bq-fond: #F4F5F8;
        }
        body { background: var(--bq-fond); font-feature-settings: "tnum"; }
        .navbar-vertical { background: #16233F !important; }
        .navbar-vertical .nav-link { border-radius: 8px; margin: 1px 8px; }
        .navbar-vertical .nav-item.active > .nav-link,
        .navbar-vertical .nav-link:hover { background: rgba(255,255,255,.08); }
        .navbar-vertical .nav-item.active > .nav-link { box-shadow: inset 3px 0 0 var(--bq-or); }
        .menu-titre { font-size: .68rem; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.45); padding: 18px 20px 6px; }
        .brand-boutique { font-weight: 800; font-size: 1rem; line-height: 1.2; }
        .brand-boutique small { display: block; font-weight: 500; font-size: .72rem; color: rgba(255,255,255,.55); }
        .card { border: 1px solid #E6E8EE; box-shadow: 0 1px 2px rgba(16,24,40,.04); border-radius: 12px; }
        .kpi .kpi-label { font-size: .78rem; color: #6B7280; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .kpi .kpi-valeur { font-size: 1.35rem; font-weight: 800; letter-spacing: -.01em; white-space: nowrap; }
        .kpi .card-body { min-width: 0; }
        @media (min-width: 992px) and (max-width: 1399px) { .kpi .vignette { display: none; } }
        .kpi .kpi-sous { font-size: .8rem; color: #6B7280; }
        .page-titre { font-weight: 800; letter-spacing: -.01em; margin: 0; }
        .text-benefice { color: #2F9E44; } .text-perte { color: #C92A2A; }
        .pastille { display: inline-flex; align-items: center; gap: 6px; font-weight: 600; font-size: .78rem; padding: 3px 10px; border-radius: 999px; }
        table.table thead th { background: #F8F9FB; font-size: .72rem; letter-spacing: .05em; }
        .vignette { width: 44px; height: 44px; border-radius: 10px; object-fit: cover; display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .pied-app { color: #8A93A6; font-size: .8rem; }
        @media print { .navbar, .d-print-none, .pied-app { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body>
@php
    $utilisateur = auth()->user();
    $boutique = $utilisateur?->boutique;
    $estDemo = $utilisateur && $utilisateur->email === config('app.demo_email');
    $lien = function (string $route, string $icone, string $titre, string $motif = null) {
        $actif = request()->routeIs($motif ?? $route);
        return '<li class="nav-item'.($actif ? ' active' : '').'"><a class="nav-link" href="'.route($route).'"><span class="nav-link-icon"><i class="ti '.$icone.'"></i></span><span class="nav-link-title">'.$titre.'</span></a></li>';
    };
@endphp
<div class="page">
@auth
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a href="{{ route('dashboard') }}" class="navbar-brand text-decoration-none text-white d-flex align-items-center gap-2 py-3">
                <span class="avatar avatar-sm" style="background: var(--bq-or); color: #16233F;"><i class="ti ti-building-store"></i></span>
                <span class="brand-boutique text-start">{{ \Illuminate\Support\Str::limit($boutique->nom, 26) }}<small>{{ \App\Support\Activite::TYPES[$boutique->type_activite] ?? 'Commerce' }}</small></span>
            </a>
            <div class="collapse navbar-collapse" id="sidebar-menu">
                <ul class="navbar-nav">
                    {!! $lien('dashboard', 'ti-layout-dashboard', 'Tableau de bord') !!}
                    <li class="menu-titre">Caisse</li>
                    {!! $lien('ventes.create', 'ti-cash-register', 'Nouvelle vente') !!}
                    {!! $lien('ventes.index', 'ti-receipt', 'Historique des ventes', 'ventes.index') !!}
                    <li class="menu-titre">Stock</li>
                    {!! $lien('produits.index', 'ti-package', 'Produits', 'produits.*') !!}
                    @if ($utilisateur->isGerant())
                        {!! $lien('approvisionnements.index', 'ti-truck-delivery', 'Entrées de marchandises', 'approvisionnements.*') !!}
                        {!! $lien('categories.index', 'ti-category', 'Catégories & sections', 'categories.*') !!}
                        <li class="menu-titre">Gestion</li>
                        {!! $lien('comptabilite.index', 'ti-calculator', 'Comptabilité', 'comptabilite.*') !!}
                        {!! $lien('depenses.index', 'ti-wallet', 'Dépenses', 'depenses.*') !!}
                        {!! $lien('rapports.index', 'ti-chart-bar', 'Statistiques', 'rapports.*') !!}
                        <li class="menu-titre">Paramètres</li>
                        {!! $lien('utilisateurs.index', 'ti-users', 'Équipe', 'utilisateurs.*') !!}
                        <li class="nav-item {{ request()->routeIs('abonnement.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('abonnement.index') }}">
                                <span class="nav-link-icon"><i class="ti ti-crown"></i></span>
                                <span class="nav-link-title">
                                    Abonnement
                                    @if ($boutique->abonnement_statut === 'essai')
                                        <span class="badge bg-yellow-lt ms-1">{{ $boutique->joursEssaiRestants() }} j</span>
                                    @elseif ($boutique->abonnement_statut === 'expire')
                                        <span class="badge bg-red-lt ms-1">Expiré</span>
                                    @endif
                                </span>
                            </a>
                        </li>
                    @endif
                    @if (in_array(strtolower($utilisateur->email), array_map('strtolower', config('abonnement.superadmins')), true))
                        <li class="menu-titre">Plateforme</li>
                        {!! $lien('admin.index', 'ti-shield-lock', 'Console propriétaire', 'admin.*') !!}
                    @endif
                </ul>
            </div>
        </div>
    </aside>
@endauth

<div class="page-wrapper">
    @auth
        <header class="navbar navbar-expand-md d-print-none border-bottom bg-white">
            <div class="container-xl">
                @if ($estDemo)
                    <span class="pastille bg-yellow-lt"><i class="ti ti-eye"></i> Mode démonstration — données fictives</span>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-primary ms-2 d-none d-md-inline-flex" onclick="event.preventDefault(); document.getElementById('form-sortie-demo').submit();">Créer ma boutique</a>
                    <form id="form-sortie-demo" method="POST" action="{{ route('logout') }}" class="d-none">@csrf<input type="hidden" name="vers" value="register"></form>
                @endif
                <div class="ms-auto d-flex align-items-center gap-3">
                    <a href="{{ route('ventes.create') }}" class="btn btn-sm btn-success d-none d-sm-inline-flex"><i class="ti ti-plus me-1"></i> Vente</a>
                    <span class="text-secondary d-none d-md-inline">
                        {{ $utilisateur->name }}
                        <span class="badge bg-blue-lt ms-1">{{ $utilisateur->isGerant() ? 'Gérant' : 'Vendeur' }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm" aria-label="Se déconnecter">
                            <i class="ti ti-logout"></i><span class="d-none d-sm-inline ms-1">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <div class="page-body">
        <div class="container-xl">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert"><i class="ti ti-circle-check me-1"></i> {{ session('success') }}<a class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></a></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert"><i class="ti ti-alert-triangle me-1"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <p class="pied-app text-center mt-5 mb-2">Boutique Quartier · une création BrgCode</p>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/js/tabler.min.js"></script>
@stack('scripts')
</body>
</html>
