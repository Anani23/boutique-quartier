<?php

namespace Tests\Feature;

use App\Models\Boutique;
use App\Models\Categorie;
use App\Models\Depense;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use App\Support\Demo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GestionTest extends TestCase
{
    use RefreshDatabase;

    private function boutique(string $type = 'mixte'): array
    {
        $b = Boutique::create(['nom' => 'Test '.uniqid(), 'type_activite' => $type, 'abonnement_statut' => 'actif', 'plan' => 'mensuel', 'abonnement_expire_le' => now()->addMonth()]);
        $gerant = User::create(['boutique_id' => $b->id, 'name' => 'Gérant', 'email' => uniqid().'@g.test', 'password' => bcrypt('password'), 'role' => 'gerant']);
        $vendeur = User::create(['boutique_id' => $b->id, 'name' => 'Vendeur', 'email' => uniqid().'@v.test', 'password' => bcrypt('password'), 'role' => 'vendeur']);
        $boissons = Categorie::create(['boutique_id' => $b->id, 'nom' => 'Bières', 'section' => 'boissons']);
        $plats = Categorie::create(['boutique_id' => $b->id, 'nom' => 'Plats', 'section' => 'restaurant']);
        $biere = Produit::create(['boutique_id' => $b->id, 'categorie_id' => $boissons->id, 'nom' => 'Bière', 'prix_achat' => 450, 'prix_vente' => 700, 'quantite_stock' => 10, 'seuil_alerte' => 2, 'suivi_stock' => true]);
        $plat = Produit::create(['boutique_id' => $b->id, 'categorie_id' => $plats->id, 'nom' => 'Poulet braisé', 'prix_achat' => 1500, 'prix_vente' => 3000, 'quantite_stock' => 0, 'seuil_alerte' => 0, 'suivi_stock' => false]);

        return compact('b', 'gerant', 'vendeur', 'biere', 'plat');
    }

    public function test_inscription_cree_les_categories_selon_l_activite()
    {
        $this->post('/register', [
            'boutique_nom' => 'Maquis Chez Ama', 'type_activite' => 'bar', 'boutique_telephone' => '+228 90 00 00 00',
            'name' => 'Ama', 'email' => 'ama@test.tg', 'password' => 'motdepasse', 'password_confirmation' => 'motdepasse',
        ])->assertRedirect('/dashboard');

        $b = Boutique::where('nom', 'Maquis Chez Ama')->first();
        $this->assertSame('bar', $b->type_activite);
        $this->assertSame('essai', $b->abonnement_statut);
        $this->assertTrue($b->categories()->where('section', 'boissons')->where('nom', 'Bières')->exists());
    }

    public function test_vente_mixte_plat_sans_stock_et_boisson_avec_stock()
    {
        ['gerant' => $g, 'biere' => $biere, 'plat' => $plat] = $this->boutique();

        $this->actingAs($g)->post('/ventes', [
            'mode_paiement' => 'mobile_money', 'table_client' => 'Table 4',
            'lignes' => [['produit_id' => $biere->id, 'quantite' => 2], ['produit_id' => $plat->id, 'quantite' => 3]],
        ])->assertRedirect();

        $vente = Vente::with('lignes')->latest('id')->first();
        $this->assertEquals(2 * 700 + 3 * 3000, $vente->total);
        $this->assertEquals(2 * 450 + 3 * 1500, $vente->cout_total);
        $this->assertSame('mobile_money', $vente->mode_paiement);
        $this->assertSame('Table 4', $vente->table_client);
        $this->assertEqualsCanonicalizing(['boissons', 'restaurant'], $vente->lignes->pluck('section')->all());
        $this->assertSame(8, $biere->fresh()->quantite_stock);
        $this->assertSame(0, $plat->fresh()->quantite_stock);
    }

    public function test_stock_insuffisant_refuse()
    {
        ['vendeur' => $v, 'biere' => $biere] = $this->boutique();

        $this->actingAs($v)->post('/ventes', ['mode_paiement' => 'especes', 'lignes' => [['produit_id' => $biere->id, 'quantite' => 11]]])
            ->assertSessionHasErrors('lignes');
        $this->assertSame(10, $biere->fresh()->quantite_stock);
        $this->assertSame(0, Vente::count());
    }

    public function test_entree_de_marchandises_augmente_le_stock_et_le_prix_achat()
    {
        ['gerant' => $g, 'biere' => $biere, 'plat' => $plat] = $this->boutique();
        $autre = $this->boutique();

        $this->actingAs($g)->post('/approvisionnements', [
            'fournisseur' => 'Brasserie', 'date_reception' => now()->toDateString(),
            'lignes' => [['produit_id' => $biere->id, 'quantite' => 24, 'prix_achat_unitaire' => 480]],
        ])->assertRedirect();

        $this->assertSame(34, $biere->fresh()->quantite_stock);
        $this->assertEquals(480, $biere->fresh()->prix_achat);

        // Produit d'une autre boutique ou plat sans stock : refusés.
        $this->actingAs($g)->post('/approvisionnements', [
            'date_reception' => now()->toDateString(),
            'lignes' => [['produit_id' => $autre['biere']->id, 'quantite' => 5, 'prix_achat_unitaire' => 1]],
        ])->assertSessionHasErrors('lignes.0.produit_id');
        $this->actingAs($g)->post('/approvisionnements', [
            'date_reception' => now()->toDateString(),
            'lignes' => [['produit_id' => $plat->id, 'quantite' => 5, 'prix_achat_unitaire' => 1]],
        ])->assertSessionHasErrors('lignes.0.produit_id');
        $this->assertSame(10, $autre['biere']->fresh()->quantite_stock);
    }

    public function test_comptabilite_calcule_le_benefice_net()
    {
        ['gerant' => $g, 'vendeur' => $v, 'biere' => $biere, 'plat' => $plat] = $this->boutique();
        $this->actingAs($g)->post('/ventes', ['mode_paiement' => 'especes', 'lignes' => [['produit_id' => $biere->id, 'quantite' => 4], ['produit_id' => $plat->id, 'quantite' => 1]]]);
        $this->actingAs($g)->post('/depenses', ['categorie' => 'loyer', 'libelle' => 'Loyer', 'montant' => 1000, 'date_depense' => now()->toDateString()]);

        // CA = 2800 + 3000 = 5800 ; coût = 1800 + 1500 = 3300 ; marge = 2500 ; bénéfice = 1500
        $r = $this->actingAs($g)->get('/comptabilite?periode=mois')->assertOk()->viewData('resume');
        $this->assertEquals(5800, $r['chiffre_affaires']);
        $this->assertEquals(2500, $r['marge_brute']);
        $this->assertEquals(1500, $r['benefice_net']);

        $csv = $this->actingAs($g)->get('/comptabilite/export?periode=mois');
        $csv->assertOk();
        $this->assertStringContainsString('Bénéfice net', $csv->streamedContent());

        $this->actingAs($v)->get('/comptabilite')->assertForbidden();
        $this->actingAs($v)->get('/depenses')->assertForbidden();
    }

    public function test_isolation_des_boutiques_sur_les_depenses()
    {
        $a = $this->boutique();
        $b = $this->boutique();
        $d = Depense::create(['boutique_id' => $b['b']->id, 'user_id' => $b['gerant']->id, 'categorie' => 'loyer', 'libelle' => 'x', 'montant' => 10, 'date_depense' => now()]);

        $this->actingAs($a['gerant'])->delete('/depenses/'.$d->id)->assertForbidden();
        $this->assertNotNull($d->fresh());
    }

    public function test_un_produit_deja_vendu_ne_peut_pas_etre_supprime()
    {
        ['gerant' => $g, 'biere' => $biere] = $this->boutique();
        $this->actingAs($g)->post('/ventes', ['mode_paiement' => 'especes', 'lignes' => [['produit_id' => $biere->id, 'quantite' => 1]]]);

        $this->actingAs($g)->delete('/produits/'.$biere->id)->assertSessionHas('error');
        $this->assertNotNull($biere->fresh());
    }

    public function test_toutes_les_pages_du_gerant_s_affichent()
    {
        ['gerant' => $g, 'biere' => $biere] = $this->boutique();
        $this->actingAs($g)->post('/ventes', ['mode_paiement' => 'credit', 'lignes' => [['produit_id' => $biere->id, 'quantite' => 1]]]);
        $vente = Vente::first();

        foreach (['/dashboard', '/ventes/creer', '/ventes', '/ventes/'.$vente->id, '/produits', '/produits/creer', '/produits/'.$biere->id.'/modifier',
            '/categories', '/approvisionnements', '/approvisionnements/creer', '/depenses', '/comptabilite', '/rapports?periode=annee', '/utilisateurs', '/abonnement'] as $url) {
            $this->actingAs($g)->get($url)->assertOk();
        }
    }

    public function test_demo_et_ses_restrictions()
    {
        Demo::reinitialiser();
        $this->post('/demo')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Mode démonstration');
        $this->post('/utilisateurs', ['name' => 'X', 'email' => 'x@x.tg', 'password' => 'motdepasse'])->assertForbidden();

        // Réinitialiser deux fois ne duplique pas la démo.
        Demo::reinitialiser();
        $this->assertSame(1, Boutique::where('nom', Demo::NOM)->count());
    }

    public function test_console_proprietaire()
    {
        $client = $this->boutique();
        $client['b']->update(['abonnement_statut' => 'expire', 'abonnement_expire_le' => now()->subDay()]);
        $proprio = $this->boutique();

        $this->actingAs($proprio['gerant'])->get('/admin')->assertNotFound();

        config(['abonnement.superadmins' => [$proprio['gerant']->email]]);
        $this->actingAs($proprio['gerant'])->get('/admin')->assertOk()->assertSee($client['b']->nom);
        $this->actingAs($proprio['gerant'])->post('/admin/boutiques/'.$client['b']->id.'/prolonger', ['plan' => 'mensuel', 'encaisse' => 1])->assertSessionHas('success');

        $this->assertTrue($client['b']->fresh()->accesActif());
        $this->assertSame(1, $client['b']->paiements()->where('statut', 'reussi')->count());
    }

    public function test_retirer_un_vendeur_garde_ses_ventes_et_bloque_sa_connexion()
    {
        ['gerant' => $g, 'vendeur' => $v, 'biere' => $biere] = $this->boutique();
        $this->actingAs($v)->post('/ventes', ['mode_paiement' => 'especes', 'lignes' => [['produit_id' => $biere->id, 'quantite' => 1]]]);

        $this->actingAs($g)->delete('/utilisateurs/'.$v->id)->assertSessionHas('success');
        $this->assertFalse($v->fresh()->actif);
        $this->assertSame(1, Vente::count());

        $this->actingAs($v->fresh())->get('/dashboard')->assertRedirect('/login');
    }

    public function test_le_vendeur_ne_voit_pas_la_marge_et_l_email_proprietaire_est_protege()
    {
        ['vendeur' => $v, 'biere' => $biere] = $this->boutique();
        $this->actingAs($v)->post('/ventes', ['mode_paiement' => 'especes', 'lignes' => [['produit_id' => $biere->id, 'quantite' => 1]]]);
        $this->actingAs($v)->get('/dashboard')->assertOk()->assertDontSee('dont marge')->assertDontSee('Marge du mois');
        auth()->logout();

        config(['abonnement.superadmins' => ['patron@brgcode.tg']]);
        $this->post('/register', [
            'boutique_nom' => 'Pirate', 'type_activite' => 'bar', 'name' => 'X', 'email' => 'Patron@brgcode.tg', 'telephone' => '99887766',
            'password' => 'motdepasse', 'password_confirmation' => 'motdepasse',
        ])->assertSessionHasErrors('email');
        $this->assertFalse(User::where('email', 'Patron@brgcode.tg')->exists());
    }
}
