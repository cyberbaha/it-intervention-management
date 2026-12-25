<?php

namespace Tests\Feature;

use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\InterventionAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Demandes d'intervention : création, périmètre de visibilité, suivi des
 * actions et workflow technicien.
 */
class InterventionTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_employe_cree_une_demande_avec_le_statut_en_attente()
    {
        $employe = User::factory()->employe()->create();

        $response = $this->actingAs($employe)->post('/interventions', [
            'titre' => 'Imprimante hors ligne',
            'description' => "L'imprimante ne répond plus sur le réseau.",
            'priorite' => 'Haute',
        ]);

        $intervention = Intervention::where('titre', 'Imprimante hors ligne')->first();

        $this->assertNotNull($intervention);
        $response->assertRedirect(route('interventions.show', $intervention));

        $this->assertSame('En attente', $intervention->statut);
        $this->assertSame($employe->id, $intervention->id_demandeur);
        $this->assertNull($intervention->id_technicien);
        $this->assertNull($intervention->date_resolution);
        $this->assertNotNull($intervention->date_creation);
    }

    public function test_un_employe_ne_peut_creer_une_demande_sans_titre_ni_description()
    {
        $employe = User::factory()->employe()->create();

        $response = $this->actingAs($employe)->post('/interventions', [
            'titre' => '',
            'description' => '',
            'priorite' => 'Moyenne',
        ]);

        $response->assertSessionHasErrors(['titre', 'description']);
        $this->assertSame(0, Intervention::count());
    }

    public function test_un_employe_ne_peut_pas_lier_l_equipement_d_un_autre_utilisateur()
    {
        $employe = User::factory()->employe()->create();
        $autre = User::factory()->employe()->create();
        $equipementAutre = Equipement::factory()->affecteA($autre)->create();

        $this->actingAs($employe)->post('/interventions', [
            'titre' => 'Poste en panne',
            'description' => 'Le poste ne démarre plus.',
            'priorite' => 'Moyenne',
            'id_equipement' => $equipementAutre->id,
        ])->assertSessionHasErrors('id_equipement');

        $this->assertSame(0, Intervention::count());
    }

    public function test_un_employe_ne_peut_lier_que_son_propre_equipement()
    {
        $employe = User::factory()->employe()->create();
        $equipement = Equipement::factory()->affecteA($employe)->create();

        $this->actingAs($employe)->post('/interventions', [
            'titre' => 'Poste en panne',
            'description' => 'Le poste ne démarre plus.',
            'priorite' => 'Moyenne',
            'id_equipement' => $equipement->id,
        ])->assertSessionHasNoErrors();

        $intervention = Intervention::where('titre', 'Poste en panne')->firstOrFail();
        $this->assertSame($equipement->id, $intervention->id_equipement);
    }

    public function test_un_employe_ne_voit_que_ses_propres_demandes()
    {
        $employe = User::factory()->employe()->create();
        $autre = User::factory()->employe()->create();

        Intervention::factory()->create([
            'titre' => "Demande qui m'appartient",
            'id_demandeur' => $employe->id,
        ]);

        Intervention::factory()->create([
            'titre' => "Demande qui n'est pas la mienne",
            'id_demandeur' => $autre->id,
        ]);

        $response = $this->actingAs($employe)->get('/interventions');

        $response->assertStatus(200);
        $response->assertSee("Demande qui m'appartient");
        $response->assertDontSee("Demande qui n'est pas la mienne");
    }

    public function test_un_employe_peut_filtrer_et_rechercher_dans_ses_demandes()
    {
        $employe = User::factory()->employe()->create();

        Intervention::factory()->create([
            'titre' => 'Clavier défectueux',
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
        ]);

        Intervention::factory()->create([
            'titre' => 'Écran qui scintille',
            'statut' => 'En cours',
            'id_demandeur' => $employe->id,
        ]);

        $recherche = $this->actingAs($employe)->get('/interventions?q=' . urlencode('Clavier'));
        $recherche->assertStatus(200);
        $recherche->assertSee('Clavier défectueux');
        $recherche->assertDontSee('Écran qui scintille');

        $filtre = $this->actingAs($employe)->get('/interventions?statut=En+cours');
        $filtre->assertStatus(200);
        $filtre->assertSee('Écran qui scintille');
        $filtre->assertDontSee('Clavier défectueux');
    }

    public function test_un_employe_peut_consulter_l_historique_des_actions_de_sa_demande()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'titre' => 'Serveur à remplacer',
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        InterventionAction::factory()->create([
            'id_intervention' => $intervention->id,
            'id_utilisateur' => $technicien->id,
            'description_action' => 'Remplacement du disque serveur effectué',
        ]);

        $response = $this->actingAs($employe)->get(route('interventions.show', $intervention));

        $response->assertStatus(200);
        $response->assertSee('Remplacement du disque serveur effectué');
    }

    public function test_un_employe_ne_peut_pas_consulter_la_demande_d_un_autre()
    {
        $employe = User::factory()->employe()->create();
        $autre = User::factory()->employe()->create();

        $intervention = Intervention::factory()->create(['id_demandeur' => $autre->id]);

        $this->actingAs($employe)
            ->get(route('interventions.show', $intervention))
            ->assertStatus(403);
    }

    public function test_un_technicien_affecte_change_le_statut_de_l_intervention()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'statut' => 'En attente',
            'date_resolution' => null,
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($technicien)
            ->put(route('interventions.statut', $intervention), ['statut' => 'En cours'])
            ->assertRedirect(route('interventions.show', $intervention));

        $this->assertSame('En cours', $intervention->fresh()->statut);
    }

    public function test_une_transition_de_statut_non_autorisee_est_refusee()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'statut' => 'En attente',
            'date_resolution' => null,
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        // En attente -> En cours -> Terminée : « Terminée » n'est pas
        // autorisée directement depuis « En attente ».
        $response = $this->from(route('interventions.show', $intervention))
            ->actingAs($technicien)
            ->put(route('interventions.statut', $intervention), ['statut' => 'Terminée']);

        $response->assertSessionHas('error');
        $this->assertSame('En attente', $intervention->fresh()->statut);
        $this->assertNull($intervention->fresh()->date_resolution);
    }

    public function test_le_statut_terminee_renseigne_la_date_de_resolution()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'statut' => 'En cours',
            'date_resolution' => null,
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($technicien)
            ->put(route('interventions.statut', $intervention), ['statut' => 'Terminée'])
            ->assertRedirect(route('interventions.show', $intervention));

        $intervention->refresh();

        $this->assertSame('Terminée', $intervention->statut);
        $this->assertNotNull($intervention->date_resolution);
    }

    public function test_un_technicien_non_affecte_ne_peut_pas_changer_le_statut()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();
        $assigne = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
            'id_technicien' => $assigne->id,
        ]);

        $this->actingAs($technicien)
            ->put(route('interventions.statut', $intervention), ['statut' => 'En cours'])
            ->assertStatus(403);

        $this->assertSame('En attente', $intervention->fresh()->statut);
    }

    public function test_un_technicien_affecte_ne_peut_pas_reaffecter_la_demande_via_modification()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();
        $autre = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'titre' => 'Titre initial',
            'description' => 'Description initiale',
            'priorite' => 'Moyenne',
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($technicien)
            ->put(route('interventions.update', $intervention), [
                'titre' => 'Titre modifié',
                'description' => 'Description modifiée',
                'priorite' => 'Moyenne',
                'statut' => 'En attente',
                'id_technicien' => $autre->id,
            ])
            ->assertRedirect(route('interventions.show', $intervention));

        $intervention->refresh();

        $this->assertSame('Titre modifié', $intervention->titre);
        $this->assertSame($technicien->id, $intervention->id_technicien);
    }

    public function test_un_administrateur_peut_reaffecter_la_demande_via_modification()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();
        $nouveauTechnicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($admin)
            ->put(route('interventions.update', $intervention), [
                'titre' => $intervention->titre,
                'description' => $intervention->description,
                'priorite' => $intervention->priorite,
                'statut' => $intervention->statut,
                'id_technicien' => $nouveauTechnicien->id,
            ])
            ->assertRedirect(route('interventions.show', $intervention));

        $this->assertSame($nouveauTechnicien->id, $intervention->fresh()->id_technicien);
    }

    public function test_un_administrateur_ne_peut_affecter_que_un_technicien()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();
        $intervention = Intervention::factory()->create([
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
            'id_technicien' => null,
        ]);

        $this->actingAs($admin)
            ->put(route('interventions.update', $intervention), [
                'titre' => $intervention->titre,
                'description' => $intervention->description,
                'priorite' => $intervention->priorite,
                'statut' => $intervention->statut,
                'id_technicien' => $employe->id,
            ])
            ->assertSessionHasErrors('id_technicien');

        $this->assertNull($intervention->fresh()->id_technicien);
    }

    public function test_un_technicien_ajoute_une_action_technique_a_l_intervention()
    {
        $employe = User::factory()->employe()->create();
        $technicien = User::factory()->technicien()->create();

        $intervention = Intervention::factory()->create([
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
        ]);

        $this->actingAs($technicien)
            ->post(route('interventions.actions.store', $intervention), [
                'description_action' => 'Diagnostic effectué, pièce commandée',
            ])
            ->assertRedirect(route('interventions.show', $intervention));

        $this->assertDatabaseHas('intervention_actions', [
            'id_intervention' => $intervention->id,
            'id_utilisateur' => $technicien->id,
            'description_action' => 'Diagnostic effectué, pièce commandée',
        ]);
    }

    public function test_un_employe_ne_peut_pas_ajouter_d_action_technique()
    {
        $employe = User::factory()->employe()->create();

        $intervention = Intervention::factory()->create([
            'id_demandeur' => $employe->id,
        ]);

        $this->actingAs($employe)
            ->post(route('interventions.actions.store', $intervention), [
                'description_action' => 'Action non autorisée',
            ])
            ->assertStatus(403);

        $this->assertSame(0, InterventionAction::count());
    }

    public function test_un_administrateur_supprime_une_intervention_et_ses_actions()
    {
        $admin = User::factory()->administrateur()->create();
        $intervention = Intervention::factory()->create();
        InterventionAction::factory()->create(['id_intervention' => $intervention->id]);

        $this->actingAs($admin)
            ->delete(route('interventions.destroy', $intervention))
            ->assertRedirect(route('interventions.index'));

        $this->assertDatabaseMissing('interventions', ['id' => $intervention->id]);
        $this->assertDatabaseMissing('intervention_actions', ['id_intervention' => $intervention->id]);
    }
}
