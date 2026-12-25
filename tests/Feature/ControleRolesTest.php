<?php

namespace Tests\Feature;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Contrôle d'accès par rôle sur les espaces d'administration et de
 * supervision.
 */
class ControleRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_employe_n_accede_pas_a_la_gestion_des_utilisateurs()
    {
        $employe = User::factory()->employe()->create();

        $this->actingAs($employe)->get('/admin/utilisateurs')->assertStatus(403);
    }

    public function test_la_page_403_redirige_vers_le_tableau_de_bord_de_l_utilisateur()
    {
        $employe = User::factory()->employe()->create();

        $response = $this->actingAs($employe)->get('/admin/dashboard');

        $response->assertStatus(403);
        $response->assertSee('Accès non autorisé', false);
        $response->assertSee(route('dashboard'), false);
    }

    public function test_un_employe_n_accede_pas_a_la_supervision_des_interventions()
    {
        $employe = User::factory()->employe()->create();

        $this->actingAs($employe)->get('/admin/interventions')->assertStatus(403);
    }

    public function test_un_employe_n_accede_pas_a_l_administration_du_parc()
    {
        $employe = User::factory()->employe()->create();

        $this->actingAs($employe)->get('/admin/equipements')->assertStatus(403);
    }

    public function test_un_technicien_n_accede_pas_a_l_administration()
    {
        $technicien = User::factory()->technicien()->create();

        $this->actingAs($technicien)->get('/admin/utilisateurs')->assertStatus(403);
        $this->actingAs($technicien)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($technicien)->get('/admin/equipements')->assertStatus(403);
        $this->actingAs($technicien)->get('/admin/interventions')->assertStatus(403);
    }

    public function test_un_technicien_accede_a_son_tableau_de_bord_d_interventions()
    {
        $technicien = User::factory()->technicien()->create();
        $employe = User::factory()->employe()->create();

        Intervention::factory()->create([
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($technicien)->get('/technicien/interventions')->assertStatus(200);
    }

    public function test_un_administrateur_accede_a_tous_les_espaces_de_supervision()
    {
        $admin = User::factory()->administrateur()->create();

        $this->actingAs($admin)->get('/admin/interventions')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/equipements')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/utilisateurs')->assertStatus(200);
    }

    public function test_un_technicien_ne_peut_pas_reaffecter_une_intervention()
    {
        $technicien = User::factory()->technicien()->create();
        $autre = User::factory()->technicien()->create();
        $employe = User::factory()->employe()->create();

        $intervention = Intervention::factory()->create([
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($technicien)
            ->patch(route('interventions.affecter', $intervention), ['id_technicien' => $autre->id])
            ->assertStatus(403);

        $this->assertSame($technicien->id, $intervention->fresh()->id_technicien);
    }

    public function test_un_administrateur_peut_reaffecter_une_intervention()
    {
        $admin = User::factory()->administrateur()->create();
        $technicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create();

        $this->actingAs($admin)
            ->patch(route('interventions.affecter', $intervention), ['id_technicien' => $technicien->id])
            ->assertRedirect();

        $this->assertSame($technicien->id, $intervention->fresh()->id_technicien);
    }

    public function test_un_employe_ne_peut_pas_supprimer_un_compte_utilisateur()
    {
        $employe = User::factory()->employe()->create();
        $autre = User::factory()->employe()->create();

        $this->actingAs($employe)
            ->delete('/admin/utilisateurs/' . $autre->id)
            ->assertStatus(403);

        $this->assertDatabaseHas('users', ['id' => $autre->id]);
    }
}
