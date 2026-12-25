<?php

namespace Tests\Feature;

use App\Models\BaseDeConnaissance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Base de connaissances : consultation ouverte à tous, gestion réservée aux
 * administrateurs.
 */
class BaseDeConnaissanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_tous_les_utilisateurs_connectes_peuvent_consulter_la_base()
    {
        BaseDeConnaissance::factory()->create([
            'titre' => 'Imprimante hors ligne — procédure',
        ]);

        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();
        $admin = User::factory()->administrateur()->create();

        foreach ([$employe, $technicien, $admin] as $utilisateur) {
            $response = $this->actingAs($utilisateur)->get('/base-connaissance');

            $response->assertStatus(200);
            $response->assertSee('Imprimante hors ligne — procédure');
        }
    }

    public function test_un_employe_ne_peut_pas_gerer_les_articles()
    {
        $employe = User::factory()->employe()->create();

        $this->actingAs($employe)->get('/base-connaissance/creer')->assertStatus(403);

        $this->actingAs($employe)->post('/base-connaissance', [
            'titre' => 'Article interdit',
            'categorie' => 'Général',
            'probleme' => 'Problème',
            'solution' => 'Solution',
        ])->assertStatus(403);

        $this->assertSame(0, BaseDeConnaissance::count());
    }

    public function test_un_technicien_ne_peut_pas_gerer_les_articles()
    {
        $technicien = User::factory()->technicien()->create();

        $this->actingAs($technicien)->get('/base-connaissance/creer')->assertStatus(403);

        $this->actingAs($technicien)->post('/base-connaissance', [
            'titre' => 'Article technicien',
            'categorie' => 'Général',
            'probleme' => 'Problème',
            'solution' => 'Solution',
        ])->assertStatus(403);

        $this->assertSame(0, BaseDeConnaissance::count());
    }

    public function test_un_administrateur_peut_creer_un_article()
    {
        $admin = User::factory()->administrateur()->create();

        $this->actingAs($admin)->get('/base-connaissance/creer')->assertStatus(200);

        $this->actingAs($admin)->post('/base-connaissance', [
            'titre' => 'Poste bloqué au démarrage',
            'categorie' => 'Système',
            'probleme' => "Le poste reste bloqué sur l'écran de mise à jour.",
            'solution' => 'Forcer la mise à jour en mode sans échec.',
        ])->assertRedirect(route('base-connaissance.index'));

        $this->assertDatabaseHas('base_de_connaissances', [
            'titre' => 'Poste bloqué au démarrage',
            'categorie' => 'Système',
            'id_auteur' => $admin->id,
        ]);
    }

    public function test_seul_un_administrateur_peut_modifier_un_article()
    {
        $technicien = User::factory()->technicien()->create();
        $admin = User::factory()->administrateur()->create();

        $article = BaseDeConnaissance::factory()->create([
            'titre' => 'Article partagé',
            'categorie' => 'Général',
        ]);

        $this->actingAs($technicien)
            ->put('/base-connaissance/' . $article->id, [
                'titre' => 'Article détourné',
                'categorie' => 'Général',
                'probleme' => 'Problème',
                'solution' => 'Solution',
            ])
            ->assertStatus(403);

        $this->assertSame('Article partagé', $article->fresh()->titre);

        $this->actingAs($admin)
            ->put('/base-connaissance/' . $article->id, [
                'titre' => 'Article validé',
                'categorie' => 'Réseau',
                'probleme' => 'Problème mis à jour',
                'solution' => 'Solution mise à jour',
            ])
            ->assertRedirect(route('base-connaissance.index'));

        $this->assertSame('Article validé', $article->fresh()->titre);
        $this->assertSame('Réseau', $article->fresh()->categorie);
    }

    public function test_un_administrateur_peut_supprimer_un_article()
    {
        $admin = User::factory()->administrateur()->create();

        $article = BaseDeConnaissance::factory()->create();

        $this->actingAs($admin)
            ->delete('/base-connaissance/' . $article->id)
            ->assertRedirect(route('base-connaissance.index'));

        $this->assertDatabaseMissing('base_de_connaissances', ['id' => $article->id]);
    }

    public function test_un_technicien_ne_peut_pas_supprimer_un_article()
    {
        $technicien = User::factory()->technicien()->create();
        $article = BaseDeConnaissance::factory()->create();

        $this->actingAs($technicien)
            ->delete('/base-connaissance/' . $article->id)
            ->assertStatus(403);

        $this->assertDatabaseHas('base_de_connaissances', ['id' => $article->id]);
    }
}
