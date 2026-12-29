<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Quartier — caisse, stock et comptabilité pour bars, restaurants et boutiques</title>
    <meta name="description" content="Logiciel de caisse en ligne pour maquis, bars, restaurants et épiceries : ventes par section, stock, entrées de marchandises, dépenses, bénéfice. Essai gratuit {{ config('abonnement.essai_jours') }} jours.">
    <meta name="theme-color" content="#16233F">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="192x192" href="/icones/icone-192.png">
    <link rel="apple-touch-icon" href="/icones/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.48.0/dist/tabler-icons.min.css" rel="stylesheet">
    <style>
        :root { --nuit: #16233F; --bleu: #1F3A6E; --or: #C98A1B; --or-clair: #F5D79A; --fond: #F7F5F0; --texte: #1C2333; --gris: #5B6475; --bord: #E4E1D8; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Manrope', system-ui, sans-serif; color: var(--texte); background: var(--fond); line-height: 1.6; }
        a { color: var(--bleu); }
        .conteneur { max-width: 1140px; margin: 0 auto; padding: 0 20px; }
        header.barre { background: var(--nuit); color: #fff; }
        header.barre .conteneur { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-top: 14px; padding-bottom: 14px; flex-wrap: wrap; }
        .logo { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.1rem; color: #fff; text-decoration: none; }
        .logo span.ic { width: 34px; height: 34px; border-radius: 9px; background: var(--or); color: var(--nuit); display: inline-flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        nav.liens { display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
        nav.liens a { color: rgba(255,255,255,.8); text-decoration: none; font-weight: 600; font-size: .92rem; }
        nav.liens a:hover { color: #fff; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; font: inherit; font-weight: 700; border-radius: 10px; padding: 12px 20px; border: 2px solid transparent; cursor: pointer; text-decoration: none; min-height: 46px; }
        .btn-or { background: var(--or); color: var(--nuit); }
        .btn-or:hover { background: #B57A12; color: var(--nuit); }
        .btn-contour { border-color: rgba(255,255,255,.5); color: #fff; background: transparent; }
        .btn-contour:hover { border-color: #fff; }
        .btn-bleu { background: var(--bleu); color: #fff; }
        .btn-bleu:hover { background: var(--nuit); color: #fff; }
        .btn-sm { padding: 8px 14px; min-height: 40px; font-size: .9rem; }
        .hero { background: var(--nuit); color: #fff; padding: 56px 0 72px; }
        .hero .grille { display: grid; grid-template-columns: 1.1fr .9fr; gap: 48px; align-items: center; }
        .hero h1 { font-size: clamp(2rem, 4.4vw, 3.2rem); line-height: 1.1; margin: 0 0 18px; letter-spacing: -.02em; font-weight: 800; }
        .hero h1 em { font-style: normal; color: var(--or-clair); }
        .hero p.sous { font-size: 1.12rem; color: rgba(255,255,255,.8); margin: 0 0 28px; max-width: 34em; }
        .hero .actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .hero .note { margin-top: 16px; font-size: .88rem; color: rgba(255,255,255,.6); }
        .ticket { background: #FFFDF8; color: var(--texte); border-radius: 14px; padding: 22px; box-shadow: 0 24px 60px rgba(0,0,0,.35); max-width: 380px; margin-left: auto; font-size: .92rem; }
        .ticket .tete { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #CFC8B8; padding-bottom: 12px; margin-bottom: 12px; }
        .ticket .onglets { display: flex; gap: 6px; margin-bottom: 12px; flex-wrap: wrap; }
        .ticket .onglet { padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: .78rem; background: #EEF1F7; color: var(--bleu); }
        .ticket .onglet.actif { background: var(--bleu); color: #fff; }
        .ticket .ligne { display: flex; justify-content: space-between; padding: 6px 0; }
        .ticket .total { display: flex; justify-content: space-between; border-top: 1px dashed #CFC8B8; margin-top: 8px; padding-top: 12px; font-weight: 800; font-size: 1.2rem; }
        .ticket .legende { font-size: .75rem; color: var(--gris); margin-top: 10px; text-align: center; }
        section { padding: 72px 0; }
        h2.titre { font-size: clamp(1.6rem, 3vw, 2.2rem); margin: 0 0 10px; letter-spacing: -.01em; font-weight: 800; }
        p.chapo { color: var(--gris); margin: 0 0 36px; max-width: 46em; font-size: 1.05rem; }
        .cartes { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .carte { background: #fff; border: 1px solid var(--bord); border-radius: 14px; padding: 22px; }
        .carte i.ti { font-size: 1.6rem; color: var(--bleu); }
        .carte h3 { margin: 10px 0 6px; font-size: 1.05rem; }
        .carte p { margin: 0; color: var(--gris); font-size: .95rem; }
        .fonctions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .bande { background: #fff; border-top: 1px solid var(--bord); border-bottom: 1px solid var(--bord); }
        .etapes { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; counter-reset: etape; }
        .etape { position: relative; padding-left: 56px; }
        .etape::before { counter-increment: etape; content: counter(etape); position: absolute; left: 0; top: 0; width: 40px; height: 40px; border-radius: 50%; background: var(--or); color: var(--nuit); font-weight: 800; display: flex; align-items: center; justify-content: center; }
        .etape h3 { margin: 6px 0 4px; font-size: 1.05rem; }
        .etape p { margin: 0; color: var(--gris); }
        .tarifs { display: grid; grid-template-columns: repeat(2, minmax(0, 340px)); gap: 20px; justify-content: center; }
        .tarif { background: #fff; border: 1px solid var(--bord); border-radius: 16px; padding: 28px; }
        .tarif.vedette { border: 2px solid var(--bleu); }
        .tarif .prix { font-size: 2.4rem; font-weight: 800; letter-spacing: -.02em; }
        .tarif .prix small { font-size: 1rem; color: var(--gris); font-weight: 600; }
        .tarif ul { list-style: none; padding: 0; margin: 18px 0 24px; }
        .tarif li { padding: 5px 0; display: flex; gap: 8px; }
        .tarif li i { color: #2F9E44; }
        .badge-or { display: inline-block; background: var(--or-clair); color: #6B4A0B; font-weight: 700; font-size: .78rem; padding: 3px 10px; border-radius: 999px; }
        details { background: #fff; border: 1px solid var(--bord); border-radius: 12px; padding: 16px 20px; margin-bottom: 10px; }
        summary { font-weight: 700; cursor: pointer; }
        details p { color: var(--gris); margin: 10px 0 0; }
        .final { background: var(--bleu); color: #fff; text-align: center; }
        .final p { color: rgba(255,255,255,.8); }
        footer { background: var(--nuit); color: rgba(255,255,255,.65); padding: 28px 0; font-size: .9rem; }
        footer .conteneur { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        footer a { color: #fff; }
        form.inline { display: inline; margin: 0; }
        @media (max-width: 900px) {
            .hero .grille { grid-template-columns: 1fr; }
            .ticket { margin: 0 auto; }
            .cartes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .fonctions, .etapes { grid-template-columns: 1fr; }
            .tarifs { grid-template-columns: 1fr; }
            nav.liens a.ancre { display: none; }
        }
        @media (max-width: 520px) { .cartes { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
@php $fcfa = fn ($n) => number_format($n, 0, ',', ' '); @endphp
<header class="barre">
    <div class="conteneur">
        <a href="{{ route('accueil') }}" class="logo"><span class="ic"><i class="ti ti-building-store"></i></span> Boutique Quartier</a>
        <nav class="liens" aria-label="Navigation principale">
            <a class="ancre" href="#fonctions">Fonctions</a>
            <a class="ancre" href="#tarifs">Tarifs</a>
            <a class="ancre" href="#questions">Questions</a>
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-or btn-sm">Essai gratuit</a>
        </nav>
    </div>
</header>

<main>
<section class="hero">
    <div class="conteneur grille">
        <div>
            <h1>La caisse et la comptabilité de votre <em>bar, restaurant ou boutique</em>.</h1>
            <p class="sous">Encaissez boissons, plats et produits en quelques secondes, suivez votre stock et vos livraisons, et sachez chaque soir ce que vous avez vraiment gagné. Sur téléphone, tablette ou ordinateur.</p>
            <div class="actions">
                <a href="{{ route('register') }}" class="btn btn-or">Créer ma boutique gratuitement <i class="ti ti-arrow-right"></i></a>
                @if ($demo)
                    <form method="POST" action="{{ route('demo') }}" class="inline">
                        @csrf
                        <button class="btn btn-contour"><i class="ti ti-player-play"></i> Essayer la démo</button>
                    </form>
                @endif
            </div>
            <p class="note">{{ config('abonnement.essai_jours') }} jours d'essai, sans carte bancaire. Ensuite à partir de {{ $fcfa($prix['mensuel']) }} FCFA par mois.</p>
        </div>
        <div aria-hidden="true">
            <div class="ticket">
                <div class="tete"><strong>Table 4</strong><span style="color: var(--gris)">20:42</span></div>
                <div class="onglets"><span class="onglet actif">Boissons</span><span class="onglet">Restaurant</span><span class="onglet">Alimentation</span></div>
                <div class="ligne"><span>2 × Bière blonde 65 cl</span><strong>1 400</strong></div>
                <div class="ligne"><span>1 × Poulet braisé + attiéké</span><strong>3 000</strong></div>
                <div class="ligne"><span>2 × Soda 33 cl</span><strong>800</strong></div>
                <div class="total"><span>Total</span><span>5 200 FCFA</span></div>
                <div class="ligne" style="color: var(--gris)"><span>Mobile Money</span><span>reçu n° R-0412</span></div>
                <div class="legende">Exemple de ticket</div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="conteneur">
        <h2 class="titre">Pensé pour les commerces d'ici</h2>
        <p class="chapo">Choisissez votre activité à l'inscription : les rayons et catégories sont créés pour vous, prêts à recevoir vos produits.</p>
        <div class="cartes">
            <div class="carte"><i class="ti ti-glass-full"></i><h3>Bar, buvette, maquis</h3><p>Bières, sodas, spiritueux par casiers, ventes par table, monnaie à rendre calculée.</p></div>
            <div class="carte"><i class="ti ti-tools-kitchen-2"></i><h3>Restaurant, fast-food</h3><p>Plats vendus « à la demande » sans stock, coût de revient par portion pour connaître la marge.</p></div>
            <div class="carte"><i class="ti ti-basket"></i><h3>Épicerie, alimentation</h3><p>Stock au produit près, alertes de rupture, QR code par article à scanner avec le téléphone.</p></div>
            <div class="carte"><i class="ti ti-building-store"></i><h3>Bar-restaurant + boutique</h3><p>Les trois sections dans une seule caisse, avec des chiffres séparés pour chaque section.</p></div>
        </div>
    </div>
</section>

<section class="bande" id="fonctions">
    <div class="conteneur">
        <h2 class="titre">Tout ce qu'il faut pour gérer, rien de compliqué</h2>
        <p class="chapo">Une seule application pour la caisse, le stock et les comptes. Le gérant voit tout, les vendeurs encaissent.</p>
        <div class="fonctions">
            <div class="carte"><i class="ti ti-cash-register"></i><h3>Caisse rapide</h3><p>Onglets Boissons / Restaurant / Alimentation, gros boutons tactiles, espèces, Mobile Money, carte ou crédit client.</p></div>
            <div class="carte"><i class="ti ti-truck-delivery"></i><h3>Entrées de marchandises</h3><p>Saisissez chaque livraison fournisseur : le stock monte tout seul et le prix d'achat est mis à jour.</p></div>
            <div class="carte"><i class="ti ti-calculator"></i><h3>Comptabilité claire</h3><p>Chiffre d'affaires, marge, dépenses (loyer, salaires, CEET, gaz…) et bénéfice net, avec export Excel.</p></div>
            <div class="carte"><i class="ti ti-chart-bar"></i><h3>Statistiques</h3><p>Ventes jour par jour, produits les plus rentables, part de chaque section, modes de paiement.</p></div>
            <div class="carte"><i class="ti ti-users"></i><h3>Équipe et contrôle</h3><p>Comptes vendeurs séparés : chaque vente porte le nom de qui l'a faite. Les vendeurs ne voient pas vos marges.</p></div>
            <div class="carte"><i class="ti ti-receipt"></i><h3>Reçus et sécurité</h3><p>Reçu imprimable ou PDF, données de chaque boutique strictement séparées, accès depuis n'importe quel appareil.</p></div>
        </div>
    </div>
</section>

<section>
    <div class="conteneur">
        <h2 class="titre">Démarrer prend 10 minutes</h2>
        <p class="chapo">Pas d'installation, pas de matériel à acheter : un téléphone ou une tablette suffit.</p>
        <div class="etapes">
            <div class="etape"><h3>Inscrivez votre commerce</h3><p>Nom, type d'activité, votre e-mail. Les sections et catégories sont prêtes.</p></div>
            <div class="etape"><h3>Ajoutez vos produits</h3><p>Prix d'achat, prix de vente et stock de départ. Les plats n'ont pas besoin de stock.</p></div>
            <div class="etape"><h3>Encaissez</h3><p>Créez les comptes de vos vendeurs et suivez vos chiffres en direct depuis votre téléphone.</p></div>
        </div>
    </div>
</section>

<section class="bande" id="tarifs">
    <div class="conteneur">
        <h2 class="titre" style="text-align: center;">Un prix simple</h2>
        <p class="chapo" style="text-align: center; margin-left: auto; margin-right: auto;">Toutes les fonctions incluses, vendeurs illimités. Paiement par Mobile Money.</p>
        <div class="tarifs">
            <div class="tarif">
                <div style="font-weight: 700; color: var(--gris);">Mensuel</div>
                <div class="prix">{{ $fcfa($prix['mensuel']) }} <small>FCFA / mois</small></div>
                <ul>
                    <li><i class="ti ti-check"></i> Caisse, stock et comptabilité</li>
                    <li><i class="ti ti-check"></i> Vendeurs illimités</li>
                    <li><i class="ti ti-check"></i> Sans engagement</li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn-bleu" style="width: 100%;">Commencer l'essai gratuit</a>
            </div>
            <div class="tarif vedette">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 700; color: var(--gris);">Annuel</span>
                    @if ($prix['annuel'] < $prix['mensuel'] * 12)<span class="badge-or">{{ round(12 - $prix['annuel'] / $prix['mensuel']) }} mois offerts</span>@endif
                </div>
                <div class="prix">{{ $fcfa($prix['annuel']) }} <small>FCFA / an</small></div>
                <ul>
                    <li><i class="ti ti-check"></i> Tout le mensuel</li>
                    <li><i class="ti ti-check"></i> Soit {{ $fcfa($prix['annuel'] / 12) }} FCFA par mois</li>
                    <li><i class="ti ti-check"></i> Un seul paiement par an</li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn-or" style="width: 100%;">Commencer l'essai gratuit</a>
            </div>
        </div>
    </div>
</section>

<section id="questions">
    <div class="conteneur" style="max-width: 820px;">
        <h2 class="titre">Questions fréquentes</h2>
        <p class="chapo">Vous ne trouvez pas votre réponse ? Écrivez-nous sur WhatsApp.</p>
        <details><summary>Faut-il installer quelque chose ?</summary><p>Non. Boutique Quartier s'ouvre dans le navigateur de votre téléphone, tablette ou ordinateur. Une connexion Internet est nécessaire pour encaisser.</p></details>
        <details><summary>Mes vendeurs peuvent-ils voir mes bénéfices ?</summary><p>Non. Un vendeur peut encaisser et consulter le stock. Les prix d'achat, la comptabilité, les dépenses et les statistiques sont réservés au gérant.</p></details>
        <details><summary>Comment gérer les plats du restaurant ?</summary><p>Créez-les en désactivant « suivre le stock ». Indiquez le coût des ingrédients d'une portion comme prix d'achat : la marge de chaque plat est alors calculée.</p></details>
        <details><summary>Comment je paie l'abonnement ?</summary><p>Par Mobile Money (T-Money, Flooz). L'activation est faite dans la journée. Pendant l'essai gratuit, rien n'est demandé.</p></details>
        <details><summary>Puis-je récupérer mes chiffres ?</summary><p>Oui, la comptabilité s'exporte en fichier Excel (CSV) sur la période de votre choix, et chaque reçu se télécharge en PDF.</p></details>
        <details><summary>Que se passe-t-il à la fin de l'essai ?</summary><p>Vos données sont conservées. Vous choisissez une formule pour continuer à encaisser ; sans abonnement, l'accès à la caisse est simplement suspendu.</p></details>
    </div>
</section>

<section class="final">
    <div class="conteneur">
        <h2 class="titre">Prêt à y voir clair dans vos comptes ?</h2>
        <p>{{ config('abonnement.essai_jours') }} jours gratuits, sans carte bancaire.</p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('register') }}" class="btn btn-or">Créer ma boutique</a>
            @if ($whatsapp)
                <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Bonjour, je voudrais en savoir plus sur Boutique Quartier.') }}" class="btn btn-contour" target="_blank" rel="noopener"><i class="ti ti-brand-whatsapp"></i> Nous écrire sur WhatsApp</a>
            @endif
        </div>
    </div>
</section>
</main>

<footer>
    <div class="conteneur">
        <span>© {{ date('Y') }} Boutique Quartier — une création <strong style="color:#fff">BrgCode</strong></span>
        <span><a href="{{ route('login') }}">Connexion</a> · <a href="{{ route('register') }}">Inscription</a></span>
    </div>
</footer>
</body>
</html>
