<?php

namespace Tests\Feature;

use App\Models\Boutique;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ComptesTest extends TestCase
{
    use RefreshDatabase;

    private function inscrire(array $champs = [])
    {
        return $this->post('/register', $champs + [
            'boutique_nom' => 'Chez Ama', 'type_activite' => 'mixte', 'name' => 'Ama Mensah',
            'telephone' => '+228 90 12 34 56', 'password' => 'secret1',
        ]);
    }

    public function test_inscription_en_une_page_sans_email()
    {
        $this->inscrire()->assertRedirect('/dashboard');

        $user = User::where('telephone', '90123456')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->email);
        $this->assertTrue($user->isGerant());
        $this->assertSame('90 12 34 56', $user->boutique->telephone);
        $this->assertAuthenticatedAs($user);
    }

    public function test_numero_deja_utilise_donne_un_message_clair_en_francais()
    {
        $this->inscrire();
        auth()->logout();

        $this->inscrire(['boutique_nom' => 'Autre', 'telephone' => '0022890123456'])
            ->assertSessionHasErrors(['telephone' => 'Ce numéro a déjà un compte. Connectez-vous, ou utilisez un autre numéro.']);
        $this->assertSame(1, Boutique::count());
    }

    public function test_messages_de_validation_en_francais()
    {
        $this->inscrire(['boutique_nom' => ''])->assertSessionHasErrors(['boutique_nom' => 'Le nom du commerce est obligatoire.']);
    }

    public function test_connexion_avec_le_numero_ecrit_de_plusieurs_facons()
    {
        $this->inscrire();
        auth()->logout();

        $this->post('/login', ['identifiant' => '90 12 34 56', 'password' => 'secret1'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        auth()->logout();

        $this->post('/login', ['identifiant' => '+22890123456', 'password' => 'secret1'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_connexion_avec_email_reste_possible()
    {
        $this->inscrire(['email' => 'ama@test.tg']);
        auth()->logout();

        $this->post('/login', ['identifiant' => 'ama@test.tg', 'password' => 'secret1'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_mauvais_mot_de_passe()
    {
        $this->inscrire();
        auth()->logout();

        $this->post('/login', ['identifiant' => '90123456', 'password' => 'faux'])->assertSessionHasErrors('identifiant');
        $this->assertGuest();
    }

    public function test_le_gerant_ajoute_un_vendeur_avec_son_numero_et_le_vendeur_se_connecte()
    {
        $this->inscrire();
        $gerant = User::first();

        $this->actingAs($gerant)->post('/utilisateurs', ['name' => 'Koffi', 'telephone' => '91 22 33 44', 'password' => 'abcd12'])
            ->assertSessionHas('identifiants');
        $vendeur = User::where('telephone', '91223344')->first();
        $this->assertTrue($vendeur->isVendeur());
        $this->assertSame($gerant->boutique_id, $vendeur->boutique_id);

        auth()->logout();
        $this->post('/login', ['identifiant' => '91223344', 'password' => 'abcd12'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($vendeur);
    }

    public function test_le_gerant_redonne_un_mot_de_passe_au_vendeur()
    {
        $this->inscrire();
        $gerant = User::first();
        $vendeur = User::create(['boutique_id' => $gerant->boutique_id, 'name' => 'Koffi', 'telephone' => '91223344', 'password' => Hash::make('ancien1'), 'role' => 'vendeur']);

        $this->actingAs($gerant)->post("/utilisateurs/{$vendeur->id}/mot-de-passe")->assertSessionHas('identifiants');
        $nouveau = $this->app['session.store']->get('identifiants')['mot_de_passe'];
        $this->assertTrue(Hash::check($nouveau, $vendeur->fresh()->password));
    }

    public function test_un_gerant_ne_touche_pas_aux_vendeurs_d_une_autre_boutique()
    {
        $this->inscrire();
        $gerant = User::first();
        auth()->logout();
        $this->inscrire(['boutique_nom' => 'Autre', 'telephone' => '93000000']);
        $autre = User::where('telephone', '93000000')->first();
        $vendeur = User::create(['boutique_id' => $autre->boutique_id, 'name' => 'X', 'telephone' => '94000000', 'password' => Hash::make('ancien1'), 'role' => 'vendeur']);

        $this->actingAs($gerant)->post("/utilisateurs/{$vendeur->id}/mot-de-passe")->assertForbidden();
    }

    public function test_parametres_boutique_et_compte()
    {
        $this->inscrire();
        $gerant = User::first();

        $this->actingAs($gerant)->get('/parametres')->assertOk()->assertSee('Ma boutique');
        $this->put('/parametres/boutique', ['nom' => 'Chez Ama 2', 'type_activite' => 'bar', 'adresse' => 'Agoè', 'telephone' => '90 12 34 56'])->assertSessionHas('success');
        $this->assertSame('Agoè', $gerant->boutique->fresh()->adresse);

        $this->put('/parametres/compte', ['name' => 'Ama', 'telephone' => '90123456', 'mot_de_passe_actuel' => 'secret1', 'nouveau_mot_de_passe' => 'nouveau1'])->assertSessionHas('success');
        $this->assertTrue(Hash::check('nouveau1', $gerant->fresh()->password));

        $this->put('/parametres/compte', ['name' => 'Ama', 'telephone' => '90123456', 'mot_de_passe_actuel' => 'faux', 'nouveau_mot_de_passe' => 'autre12'])
            ->assertSessionHasErrors('mot_de_passe_actuel');
    }

    public function test_guide_de_demarrage_visible_puis_masque()
    {
        $this->inscrire();
        $gerant = User::first();

        $this->actingAs($gerant)->get('/dashboard')->assertOk()->assertSee('Bien démarrer');
        $this->post('/parametres/demarrage/masquer');
        $this->get('/dashboard')->assertOk()->assertDontSee('Bien démarrer');
    }

    public function test_pages_publiques_s_affichent()
    {
        $this->get('/login')->assertOk()->assertSee('Numéro de téléphone ou e-mail');
        $this->get('/register')->assertOk()->assertSee('Créer ma boutique');
    }

    public function test_un_gerant_ne_peut_pas_prendre_l_email_proprietaire_dans_son_compte()
    {
        config(['abonnement.superadmins' => ['patron@brgcode.tg']]);
        $this->inscrire();
        $gerant = User::first();

        $this->actingAs($gerant)->put('/parametres/compte', ['name' => 'Ama', 'telephone' => '90123456', 'email' => 'patron@brgcode.tg'])
            ->assertSessionHasErrors('email');
        $this->actingAs($gerant)->post('/utilisateurs', ['name' => 'K', 'email' => 'PATRON@brgcode.tg', 'password' => 'abcd12'])
            ->assertSessionHasErrors('email');
        $this->assertFalse(User::where('email', 'like', 'patron@%')->exists());
    }
}
