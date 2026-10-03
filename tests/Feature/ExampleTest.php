<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_racine_affiche_la_page_de_presentation()
    {
        $this->get('/')->assertOk()->assertSee('Boutique Quartier')->assertSee('Essai gratuit');
    }

    public function test_un_visiteur_non_connecte_est_redirige_vers_la_connexion()
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
