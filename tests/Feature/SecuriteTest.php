<?php

namespace Tests\Feature;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Sécurité — hachage des mots de passe, garde-fous sur les comptes
 * administrateurs, validation serveur et présence du jeton CSRF.
 */
class SecuriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_mot_de_passe_n_est_jamais_stocke_en_clair()
    {
        $admin = User::factory()->administrateur()->create([
            'password' => Hash::make('motdepasse-secret'),
        ]);

        $stocke = $admin->fresh()->password;

        $this->assertNotSame('motdepasse-secret', $stocke);
        $this->assertStringStartsWith('$2y$', $stocke);
        $this->assertTrue(Hash::check('motdepasse-secret', $stocke));
    }

    public function test_un_administrateur_ne_peut_pas_retirer_son_propre_role()
    {
        $admin = User::factory()->administrateur()->create();

        $response = $this->actingAs($admin)
            ->put('/admin/utilisateurs/' . $admin->id . '/role', ['role' => 'Employé']);

        $response->assertSessionHas('error');
        $this->assertSame('Administrateur', $admin->fresh()->role);
    }

    public function test_un_administrateur_peut_modifier_le_role_d_un_autre_compte()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        $this->actingAs($admin)
            ->put('/admin/utilisateurs/' . $employe->id . '/role', ['role' => 'Technicien'])
            ->assertRedirect();

        $this->assertSame('Technicien', $employe->fresh()->role);
    }

    public function test_un_administrateur_ne_peut_pas_supprimer_son_propre_compte()
    {
        $admin = User::factory()->administrateur()->create();

        $response = $this->actingAs($admin)
            ->delete('/admin/utilisateurs/' . $admin->id);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_un_compte_encore_reference_ne_peut_pas_etre_supprime()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        Intervention::factory()->create(['id_demandeur' => $employe->id]);

        $response = $this->actingAs($admin)
            ->delete('/admin/utilisateurs/' . $employe->id);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $employe->id]);
    }

    public function test_les_donnees_de_formulaire_sont_validees_cote_serveur()
    {
        $employe = User::factory()->employe()->create();

        // Titre et description obligatoires.
        $this->actingAs($employe)->post('/interventions', [
            'titre' => '',
            'description' => '',
            'priorite' => 'Moyenne',
        ])->assertSessionHasErrors(['titre', 'description']);

        // Priorité hors enum refusée.
        $this->actingAs($employe)->post('/interventions', [
            'titre' => 'Titre valide',
            'description' => 'Description valide',
            'priorite' => 'Urgence',
        ])->assertSessionHasErrors('priorite');

        $this->assertSame(0, Intervention::count());
    }

    public function test_un_utilisateur_cree_par_un_administrateur_est_marque_comme_verifie()
    {
        $admin = User::factory()->administrateur()->create();

        $this->actingAs($admin)
            ->post('/admin/utilisateurs', [
                'nom' => 'Test',
                'prenom' => 'Utilisateur',
                'email' => 'nouveau@example.test',
                'mot_de_passe' => 'Fixture-Password-123!',
                'mot_de_passe_confirmation' => 'Fixture-Password-123!',
                'role' => 'Employé',
                'departement' => 'Informatique',
            ])
            ->assertRedirect(route('utilisateurs.index'));

        $utilisateur = User::where('email', 'nouveau@example.test')->firstOrFail();

        $this->assertTrue($utilisateur->hasVerifiedEmail());
    }

    public function test_le_jeton_csrf_est_present_dans_les_formulaires()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('name="_token"', false);
    }
}
