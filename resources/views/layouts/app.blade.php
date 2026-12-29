<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#16233F">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="192x192" href="/icones/icone-192.png">
    <link rel="apple-touch-icon" href="/icones/apple-touch-icon.png">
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
        /* Boutons et champs plus confortables au doigt */
        .btn { border-radius: 10px; font-weight: 600; }
        .btn-lg { min-height: 50px; }
        .form-control, .form-select { border-radius: 10px; }
        .input-group > .form-control, .input-group > .input-group-text, .input-group > .btn { border-radius: 0; }
        .input-group > :first-child { border-top-left-radius: 10px !important; border-bottom-left-radius: 10px !important; }
        .input-group > :last-child { border-top-right-radius: 10px !important; border-bottom-right-radius: 10px !important; }
        .form-selectgroup-input:checked + .form-selectgroup-label { border-color: var(--tblr-primary); background: rgba(31,58,110,.06); color: var(--tblr-primary); }
        details > summary { cursor: pointer; }
        /* Écrans de connexion et d'inscription */
        .auth-carte { max-width: 1000px; margin: 1.5rem auto; min-height: 70vh; }
        .auth-panneau { background: #16233F; }
        .auth-bandeau { background: #16233F; padding: 18px 20px; }
        .auth-formulaire { max-width: 500px; margin: 0 auto; }
        /* Guide de démarrage */
        .etape { display: flex; gap: 12px; align-items: flex-start; padding: 10px 0; }
        .etape + .etape { border-top: 1px dashed #E6E8EE; }
        .etape .rond { width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: 800; background: #EEF1F7; color: var(--tblr-primary); }
        .etape.faite .rond { background: #2F9E44; color: #fff; }
        .etape.faite .etape-titre { text-decoration: line-through; color: #8A93A6; }
        /* Barre d'actions en bas de l'écran sur téléphone */
        .barre-mobile { display: none; }
        @media (max-width: 991.98px) {
            body.connecte { padding-bottom: 76px; }
            .barre-mobile { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 1030; background: #fff; border-top: 1px solid #E6E8EE; box-shadow: 0 -4px 16px rgba(16,24,40,.06); padding: 6px 4px calc(6px + env(safe-area-inset-bottom)); }
            .barre-mobile a, .barre-mobile button { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 2px; font-size: .7rem; font-weight: 600; color: #5B6475; text-decoration: none; background: none; border: 0; padding: 4px 0; }
            .barre-mobile i { font-size: 1.45rem; }
            .barre-mobile .actif { color: var(--tblr-primary); }
            .barre-mobile .vendre i { background: #2F9E44; color: #fff; border-radius: 14px; padding: 6px 14px; margin-top: -2px; }
            .barre-mobile .vendre { color: #2F9E44; }
        }
        @media (max-width: 767.98px) {
            .page-body { margin-top: .75rem; }
            .form-control, .form-select { font-size: 16px; } /* évite le zoom automatique sur téléphone */
            .page-titre { font-size: 1.35rem; }
            .kpi .kpi-valeur { font-size: 1.1rem; }
            .kpi .card-body { padding: .85rem; }
            .auth-carte { margin: 0 -12px; border-radius: 0; min-height: auto; }
            .actions-accueil .btn { flex: 1 1 auto; }
        }
        @media (min-width: 768px) { .actions-accueil { width: auto !important; } }
        @media (max-width: 575.98px) { .kpi .vignette { display: none; } }
        @media print { .navbar, .d-print-none, .pied-app, .barre-mobile { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body class="{{ auth()->check() ? 'connecte' : '' }}">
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
                    @unless ($utilisateur->isGerant())
                        <li class="menu-titre">Compte</li>
                    @endunless
                    {!! $lien('parametres.index', 'ti-settings', $utilisateur->isGerant() ? 'Ma boutique & mon compte' : 'Mon compte', 'parametres.*') !!}
                    @if ($utilisateur->estSuperAdmin())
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
                    <a href="{{ route('parametres.index') }}" class="text-secondary text-decoration-none d-none d-md-inline" title="Mon compte">
                        {{ $utilisateur->name }}
                        <span class="badge bg-blue-lt ms-1">{{ $utilisateur->isGerant() ? 'Gérant' : 'Vendeur' }}</span>
                    </a>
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
            @if ($errors->any() && View::hasSection('erreurs_en_ligne'))
                <div class="alert alert-danger" role="alert"><i class="ti ti-alert-triangle me-1"></i> Il y a un petit souci : vérifiez les champs en rouge ci-dessous.</div>
            @elseif ($errors->any())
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

@auth
    <nav class="barre-mobile d-print-none" aria-label="Accès rapide">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'actif' : '' }}"><i class="ti ti-home"></i>Accueil</a>
        <a href="{{ route('produits.index') }}" class="{{ request()->routeIs('produits.*') ? 'actif' : '' }}"><i class="ti ti-package"></i>Produits</a>
        <a href="{{ route('ventes.create') }}" class="vendre"><i class="ti ti-cash-register"></i>Vendre</a>
        <a href="{{ route('ventes.index') }}" class="{{ request()->routeIs('ventes.index') ? 'actif' : '' }}"><i class="ti ti-receipt"></i>Ventes</a>
        <button type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"><i class="ti ti-menu-2"></i>Menu</button>
    </nav>
@endauth

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/js/tabler.min.js"></script>
<script>
// Bouton « œil » des champs mot de passe
document.querySelectorAll('[data-voir-mdp]').forEach(function (lien) {
    lien.addEventListener('click', function (e) {
        e.preventDefault();
        const champ = document.getElementById(lien.dataset.voirMdp);
        const visible = champ.type === 'text';
        champ.type = visible ? 'password' : 'text';
        lien.innerHTML = visible ? '<i class="ti ti-eye"></i>' : '<i class="ti ti-eye-off"></i>';
    });
});
</script>
@stack('scripts')
</body>
</html>
