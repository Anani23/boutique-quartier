<?php

namespace App\Support;

use App\Models\Approvisionnement;
use App\Models\Boutique;
use App\Models\Categorie;
use App\Models\Depense;
use App\Models\LigneVente;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Boutique de démonstration « Le Palmier » (bar-restaurant + alimentation) avec
 * 30 jours d'activité fictive : ventes, entrées de marchandises et dépenses.
 */
class Demo
{
    const NOM = 'Le Palmier — Bar · Restaurant · Alimentation';

    public static function reinitialiser(): Boutique
    {
        return DB::transaction(function () {
            $emails = [config('app.demo_email'), 'gerant@boutique.test', 'vendeur@boutique.test'];
            $anciennes = User::whereIn('email', $emails)->pluck('boutique_id')->filter()->unique();
            User::whereIn('email', $emails)->delete();
            foreach (Boutique::whereIn('id', $anciennes)->get() as $b) {
                // ligne_ventes -> produits n'est pas en cascade : on vide les ventes d'abord.
                Vente::where('boutique_id', $b->id)->delete();
                Approvisionnement::where('boutique_id', $b->id)->delete();
                User::where('boutique_id', $b->id)->delete();
                $b->delete();
            }

            return self::creer();
        });
    }

    private static function creer(): Boutique
    {
        mt_srand(2026);

        $boutique = Boutique::create([
            'nom' => self::NOM,
            'adresse' => 'Démonstration — Lomé',
            'telephone' => '+228 00 00 00 00',
            'type_activite' => 'mixte',
            'abonnement_statut' => Boutique::STATUT_ACTIF,
            'plan' => 'annuel',
            'abonnement_expire_le' => now()->addYears(5),
        ]);

        $demo = User::create(['boutique_id' => $boutique->id, 'name' => 'Visiteur démo', 'email' => config('app.demo_email'), 'password' => Hash::make(Str::random(32)), 'role' => User::ROLE_GERANT]);
        $gerant = User::create(['boutique_id' => $boutique->id, 'name' => 'Awa Mensah', 'email' => 'gerant@boutique.test', 'password' => Hash::make('password'), 'role' => User::ROLE_GERANT]);
        $vendeur = User::create(['boutique_id' => $boutique->id, 'name' => 'Koffi Agbo', 'email' => 'vendeur@boutique.test', 'password' => Hash::make('password'), 'role' => User::ROLE_VENDEUR]);

        // [nom, section, catégorie, prix achat, prix vente, stock, seuil, suivi du stock]
        $catalogue = [
            ['Bière blonde 65 cl', 'boissons', 'Bières', 450, 700, 96, 24, true],
            ['Bière brune 65 cl', 'boissons', 'Bières', 500, 800, 48, 12, true],
            ['Soda orange 33 cl', 'boissons', 'Sodas', 250, 400, 72, 24, true],
            ['Soda cola 33 cl', 'boissons', 'Sodas', 250, 400, 60, 24, true],
            ['Eau minérale 1,5 L', 'boissons', 'Eaux & jus', 250, 500, 40, 12, true],
            ['Jus de bissap maison', 'boissons', 'Eaux & jus', 150, 500, 30, 10, true],
            ['Vin rouge (bouteille)', 'boissons', 'Vins & spiritueux', 3000, 5000, 6, 4, true],
            ['Riz sauce arachide', 'restaurant', 'Plats', 600, 1500, 0, 0, false],
            ['Fufu sauce graine', 'restaurant', 'Plats', 700, 1500, 0, 0, false],
            ['Poulet braisé + attiéké', 'restaurant', 'Grillades', 1500, 3000, 0, 0, false],
            ['Poisson braisé', 'restaurant', 'Grillades', 1500, 3000, 0, 0, false],
            ['Alloco', 'restaurant', 'Accompagnements', 200, 500, 0, 0, false],
            ['Riz parfumé 5 kg', 'alimentation', 'Épicerie', 3500, 4500, 15, 5, true],
            ['Huile végétale 1 L', 'alimentation', 'Épicerie', 1200, 1600, 3, 5, true],
            ['Sucre en morceaux 1 kg', 'alimentation', 'Épicerie', 600, 850, 25, 8, true],
            ['Lait en poudre 400 g', 'alimentation', 'Épicerie', 1800, 2300, 12, 4, true],
            ['Savon de toilette', 'alimentation', 'Hygiène & entretien', 250, 400, 0, 10, true],
        ];

        $categories = [];
        $produits = new \Illuminate\Database\Eloquent\Collection();
        foreach ($catalogue as [$nom, $section, $cat, $achat, $vente, $stock, $seuil, $suivi]) {
            $categories[$cat] ??= Categorie::create(['boutique_id' => $boutique->id, 'nom' => $cat, 'section' => $section]);
            $produits->push(Produit::create([
                'boutique_id' => $boutique->id,
                'categorie_id' => $categories[$cat]->id,
                'nom' => $nom,
                'prix_achat' => $achat,
                'prix_vente' => $vente,
                'quantite_stock' => $stock,
                'seuil_alerte' => $seuil,
                'suivi_stock' => $suivi,
            ]));
        }
        $produits->load('categorie');

        $modes = ['especes', 'especes', 'especes', 'mobile_money', 'mobile_money', 'credit'];
        $tables = [null, null, 'Table 1', 'Table 2', 'Table 4', 'Terrasse', 'À emporter'];

        for ($j = 29; $j >= 0; $j--) {
            $nbVentes = mt_rand(4, 9) + (now()->subDays($j)->isWeekend() ? 4 : 0);
            for ($k = 0; $k < $nbVentes; $k++) {
                $date = now()->subDays($j)->setTime(mt_rand(9, 22), mt_rand(0, 59));
                if ($date->isFuture()) {
                    $date = now()->subMinutes(mt_rand(5, 300));
                }
                $vente = Vente::create([
                    'boutique_id' => $boutique->id,
                    'user_id' => mt_rand(0, 2) ? $vendeur->id : $gerant->id,
                    'numero_recu' => 'R-'.$date->format('YmdHis').'-'.Str::upper(Str::random(4)),
                    'total' => 0,
                    'mode_paiement' => $modes[mt_rand(0, count($modes) - 1)],
                    'table_client' => $tables[mt_rand(0, count($tables) - 1)],
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $total = 0;
                $cout = 0;
                foreach ($produits->random(mt_rand(1, 3)) as $p) {
                    $q = mt_rand(1, 3);
                    LigneVente::create([
                        'vente_id' => $vente->id,
                        'produit_id' => $p->id,
                        'nom_produit' => $p->nom,
                        'section' => $p->section,
                        'quantite' => $q,
                        'prix_unitaire' => $p->prix_vente,
                        'prix_achat_unitaire' => $p->prix_achat,
                        'sous_total' => $p->prix_vente * $q,
                    ]);
                    $total += $p->prix_vente * $q;
                    $cout += $p->prix_achat * $q;
                }
                $vente->update(['total' => $total, 'cout_total' => $cout]);
            }
        }

        foreach ([[24, 'Brasserie du Bénin (BB Lomé)', 'Bière blonde 65 cl', 96], [17, 'Grossiste Grand Marché', 'Riz parfumé 5 kg', 10], [10, 'Brasserie du Bénin (BB Lomé)', 'Soda orange 33 cl', 72], [3, 'Grossiste Grand Marché', 'Sucre en morceaux 1 kg', 20]] as [$il_y_a, $fournisseur, $nomProduit, $qte]) {
            $p = $produits->firstWhere('nom', $nomProduit);
            $appro = Approvisionnement::create([
                'boutique_id' => $boutique->id,
                'user_id' => $gerant->id,
                'fournisseur' => $fournisseur,
                'reference' => 'BL-'.mt_rand(1000, 9999),
                'date_reception' => now()->subDays($il_y_a)->toDateString(),
                'total' => $p->prix_achat * $qte,
            ]);
            $appro->lignes()->create(['produit_id' => $p->id, 'nom_produit' => $p->nom, 'quantite' => $qte, 'prix_achat_unitaire' => $p->prix_achat, 'sous_total' => $p->prix_achat * $qte]);
        }

        foreach ([[28, 'loyer', 'Loyer du local', 60000], [20, 'electricite_eau', 'Facture CEET', 18500], [14, 'gaz_cuisine', 'Recharge gaz 12 kg', 7000], [7, 'transport', 'Livraison boissons', 3000], [1, 'salaires', 'Avance serveuse', 15000]] as [$il_y_a, $cat, $libelle, $montant]) {
            Depense::create(['boutique_id' => $boutique->id, 'user_id' => $gerant->id, 'categorie' => $cat, 'libelle' => $libelle, 'montant' => $montant, 'date_depense' => now()->subDays($il_y_a)->toDateString()]);
        }

        return $boutique;
    }
}
