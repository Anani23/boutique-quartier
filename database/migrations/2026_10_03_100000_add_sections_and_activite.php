<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sections (Boissons / Restaurant / Alimentation), type d'activité de la boutique,
 * produits sans suivi de stock (plats cuisinés), coût d'achat figé sur chaque ligne
 * de vente (pour calculer la marge) et mode de paiement / table sur les ventes.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('boutiques', function (Blueprint $table) {
            $table->string('type_activite')->default('epicerie')->after('telephone');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('section')->default('alimentation')->after('nom');
        });

        Schema::table('produits', function (Blueprint $table) {
            $table->boolean('suivi_stock')->default(true)->after('seuil_alerte');
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->string('mode_paiement')->default('especes')->after('total');
            $table->string('table_client')->nullable()->after('mode_paiement');
            $table->decimal('cout_total', 12, 2)->default(0)->after('table_client');
        });

        Schema::table('ligne_ventes', function (Blueprint $table) {
            $table->decimal('prix_achat_unitaire', 10, 2)->default(0)->after('prix_unitaire');
            $table->string('section')->default('alimentation')->after('nom_produit');
        });

        // Reprise des données existantes : catégories « boisson » reconnues par leur nom,
        // coût d'achat des anciennes lignes = prix d'achat actuel du produit.
        DB::table('categories')
            ->where(function ($q) {
                foreach (['%boisson%', '%bière%', '%biere%', '%soda%', '%jus%', '%alcool%', '%spiritueux%'] as $motif) {
                    $q->orWhereRaw('LOWER(nom) LIKE ?', [$motif]);
                }
            })
            ->update(['section' => 'boissons']);

        DB::statement('UPDATE ligne_ventes SET prix_achat_unitaire = COALESCE((SELECT prix_achat FROM produits WHERE produits.id = ligne_ventes.produit_id), 0)');
        DB::statement("UPDATE ligne_ventes SET section = COALESCE((SELECT categories.section FROM produits JOIN categories ON categories.id = produits.categorie_id WHERE produits.id = ligne_ventes.produit_id), 'alimentation')");
        DB::statement('UPDATE ventes SET cout_total = COALESCE((SELECT SUM(quantite * prix_achat_unitaire) FROM ligne_ventes WHERE ligne_ventes.vente_id = ventes.id), 0)');
    }

    public function down()
    {
        Schema::table('ligne_ventes', function (Blueprint $table) {
            $table->dropColumn(['prix_achat_unitaire', 'section']);
        });
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn(['mode_paiement', 'table_client', 'cout_total']);
        });
        Schema::table('produits', function (Blueprint $table) {
            $table->dropColumn('suivi_stock');
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('section');
        });
        Schema::table('boutiques', function (Blueprint $table) {
            $table->dropColumn('type_activite');
        });
    }
};
