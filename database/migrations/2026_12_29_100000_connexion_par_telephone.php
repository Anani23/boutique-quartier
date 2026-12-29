<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Connexion par numéro de téléphone : beaucoup de commerçants et de vendeurs
 * n'ont pas d'adresse e-mail. L'e-mail devient facultatif.
 * On ajoute aussi de quoi masquer le guide de démarrage du tableau de bord.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone', 20)->nullable()->unique()->after('email');
        });

        // Les nouvelles installations ont déjà un e-mail facultatif (migration d'origine).
        // Sur une base MySQL existante, on le rend facultatif ici, sans dépendre de doctrine/dbal.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE users MODIFY email VARCHAR(255) NULL');
        }

        Schema::table('boutiques', function (Blueprint $table) {
            $table->boolean('demarrage_masque')->default(false);
        });
    }

    public function down()
    {
        Schema::table('boutiques', function (Blueprint $table) {
            $table->dropColumn('demarrage_masque');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['telephone']);
            $table->dropColumn('telephone');
        });
    }
};
