<p align="center">
  <img src="https://img.shields.io/badge/Laravel-9-FF2D20?logo=laravel&logoColor=white" alt="Laravel 9">
  <img src="https://img.shields.io/badge/PHP-8.0-777BB4?logo=php&logoColor=white" alt="PHP 8.0">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap 5">
  <img src="https://img.shields.io/badge/license-MIT-green" alt="License MIT">
</p>

# 🏪 Boutique Quartier

Logiciel de caisse en ligne (SaaS) **multi-boutique** pour les commerces de quartier : **bars, maquis, restaurants, épiceries** et commerces mixtes. Chaque commerce s'inscrit seul, dispose de son catalogue, de son stock, de ses comptes et de son équipe — sans aucune donnée partagée entre boutiques.

Construit avec **Laravel 9**, **MySQL** et **Tabler / Bootstrap 5** (pas de build front-end requis). Une création **BrgCode** — [@Anani23](https://github.com/Anani23).

## ✨ Fonctionnalités

**Comptes simples**
- Inscription en une seule page : nom du commerce, type d'activité, votre nom, numéro de téléphone, mot de passe (e-mail facultatif)
- Connexion avec le numéro de téléphone (écrit comme on veut : `90 12 34 56`, `+228…`) ou l'e-mail
- Guide « Bien démarrer » sur le tableau de bord du nouveau gérant
- Vendeurs ajoutés avec leur numéro et un mot de passe proposé, que le gérant peut renouveler
- Page Paramètres : fiche de la boutique (adresse, téléphone des reçus) et compte personnel
- Messages d'erreur en français ; barre d'accès rapide en bas de l'écran sur téléphone ; installable comme une appli (manifest + icônes)

**Sections Boissons / Restaurant / Alimentation**
- Type d'activité choisi à l'inscription (épicerie, bar, restaurant, mixte) : catégories créées automatiquement
- Chaque catégorie appartient à une section ; caisse, stock et statistiques sont organisés par section
- Plats vendus « à la demande » (sans suivi de stock) avec coût de revient par portion

**Caisse (POS)**
- Onglets par section, grosses tuiles tactiles, recherche, scan QR code
- Modes de paiement : espèces, Mobile Money (T-Money / Flooz), carte, crédit client
- Table / client, calcul de la monnaie à rendre, barre de total fixe sur téléphone
- Décrément de stock atomique (transaction + verrou pessimiste), reçu imprimable et **PDF**

**Stock et entrées de marchandises**
- Livraisons fournisseurs (fournisseur, n° de bon, date) : le stock augmente et le prix d'achat est mis à jour
- Alertes de stock bas, valeur du stock (achat / vente), produits vendus protégés contre la suppression

**Comptabilité**
- Coût d'achat figé sur chaque ligne de vente → marge exacte même si les prix changent
- Dépenses par type (loyer, salaires, électricité & eau, gaz, transport…)
- Compte de résultat : CA − coût des marchandises = marge brute − dépenses = **bénéfice net**
- Répartition par section et par mode de paiement, ventes à crédit, trésorerie
- Journal de caisse et **export Excel (CSV)**

**Statistiques** : graphique jour par jour (CA et marge), produits les plus vendus avec leur marge, raccourcis de période.

**Commercialisation**
- Page de présentation publique avec tarifs, FAQ, contact WhatsApp et **démo en un clic** (« Le Palmier », 30 jours de données fictives, remise à zéro chaque nuit)
- Essai gratuit puis abonnement mensuel / annuel : paiement CinetPay ou Mobile Money via WhatsApp
- **Console propriétaire** `/admin` : toutes les boutiques, leur statut, activation manuelle après paiement
- Tarifs, durée d'essai, numéro WhatsApp configurables par variables d'environnement

**Sécurité** : isolation stricte des données par boutique, rôles **Gérant** / **Vendeur** (le vendeur ne voit ni prix d'achat, ni comptabilité), limitation des tentatives de connexion et d'inscription.

## 🏗️ Architecture des données

```mermaid
erDiagram
    BOUTIQUE ||--o{ USER : emploie
    BOUTIQUE ||--o{ PRODUIT : catalogue
    BOUTIQUE ||--o{ CATEGORIE : catalogue
    BOUTIQUE ||--o{ VENTE : historique
    CATEGORIE ||--o{ PRODUIT : classe
    USER ||--o{ VENTE : enregistre
    VENTE ||--o{ LIGNE_VENTE : contient
    PRODUIT ||--o{ LIGNE_VENTE : vendu_dans
```

Toute requête métier est automatiquement filtrée par `boutique_id` (voir `Controller::boutiqueId()`), et les routes de gestion (produits, catégories, rapports, utilisateurs) sont protégées par un middleware `role:gerant`.

## 🚀 Installation locale

```bash
git clone https://github.com/Anani23/boutique-quartier.git
cd boutique-quartier
composer install
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), puis :

```bash
php artisan migrate --seed
php artisan serve
```

Le seeder crée la boutique de démonstration « Le Palmier » (bar-restaurant + alimentation) avec 30 jours de ventes, de livraisons et de dépenses. Pour la recréer : `php artisan demo:reinitialiser`.

Tests : `php artisan test`.

## ☁️ Déploiement

Un `Dockerfile` prêt pour la production est inclus (Railway, Render, Fly.io...).
Voir [DEPLOY.md](DEPLOY.md) pour le guide pas à pas.

## 🔑 Comptes de démonstration

| Rôle    | Email                     | Mot de passe |
|---------|---------------------------|---------------|
| Gérant  | `gerant@boutique.test`    | `password`    |
| Vendeur | `vendeur@boutique.test`   | `password`    |

Ces comptes appartiennent à la boutique de démonstration : création d'utilisateurs et paiement y sont bloqués. Sur la page d'accueil, le bouton « Essayer la démo » connecte sans mot de passe (désactivable avec `DEMO_ACTIF=false`).

## 🛠️ Stack technique

- **Backend** : Laravel 9 / PHP 8.0
- **Base de données** : MySQL
- **Frontend** : Blade + Tabler 1.6 / Bootstrap 5 (CDN, versions figées, sans étape de build)
- **PDF** : [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf)

## 📋 Pistes d'évolution

- [ ] Envoi de photos produits (aujourd'hui : lien d'image)
- [ ] Suivi des remboursements des ventes à crédit
- [ ] Notifications de stock bas par email
- [ ] API mobile pour la caisse
