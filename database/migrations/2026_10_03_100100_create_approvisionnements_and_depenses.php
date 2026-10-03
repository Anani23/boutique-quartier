<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Entrées de marchandises (livraisons fournisseurs) : augmentent le stock.
        Schema::create('approvisionnements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('fournisseur')->nullable();
            $table->string('reference')->nullable();
            $table->date('date_reception');
            $table->decimal('total', 12, 2)->default(0);
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index(['boutique_id', 'date_reception']);
        });

        Schema::create('ligne_approvisionnements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approvisionnement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained();
            $table->string('nom_produit');
            $table->integer('quantite');
            $table->decimal('prix_achat_unitaire', 10, 2);
            $table->decimal('sous_total', 12, 2);
            $table->timestamps();
        });

        // Charges de fonctionnement (loyer, salaires, électricité...).
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('categorie');
            $table->string('libelle');
            $table->decimal('montant', 12, 2);
            $table->date('date_depense');
            $table->timestamps();
            $table->index(['boutique_id', 'date_depense']);
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->index(['boutique_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropIndex(['boutique_id', 'created_at']);
        });
        Schema::dropIfExists('depenses');
        Schema::dropIfExists('ligne_approvisionnements');
        Schema::dropIfExists('approvisionnements');
    }
};
