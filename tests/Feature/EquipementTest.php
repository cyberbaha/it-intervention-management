<?php

namespace Tests\Feature;

use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Gestion du parc informatique par l'administrateur et consultation en
 * lecture seule par les autres profils.
 */
class EquipementTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_administrateur_ajoute_un_equipement_au_parc()
    {
        $admin = User::factory()->administrateur()->create();

        $response = $this->actingAs($admin)->post('/admin/equipements', [
            'nom' => 'Portable Dell Latitude 5520',
            'categorie' => 'Ordinateur portable',
            'code_inventaire' => 'PC-TEST-001',
            'marque' => 'Dell',
            'modele' => 'Latitude 5520',
            'numero_serie' => 'SN-TEST-001',
            'description' => 'Poste de travail neuf.',
            'date_acquisition' => '2024-01-15',
            'statut' => 'En service',
        ]);

        $response->assertRedirect(route('equipements.index'));

        $this->assertDatabaseHas('equipements', [
            'nom' => 'Portable Dell Latitude 5520',
            'categorie' => 'Ordinateur portable',
            'code_inventaire' => 'PC-TEST-001',
            'marque' => 'Dell',
            'statut' => 'En service',
        ]);
    }

    public function test_le_code_inventaire_est_unique()
    {
        $admin = User::factory()->administrateur()->create();

        Equipement::factory()->create(['code_inventaire' => 'PC-DUPLIKE-001']);

        $response = $this->actingAs($admin)->post('/admin/equipements', [
            'nom' => 'Poste en double',
            'categorie' => 'Ordinateur portable',
            'code_inventaire' => 'PC-DUPLIKE-001',
            'marque' => 'HP',
            'modele' => 'ProBook',
            'statut' => 'En service',
        ]);

        $response->assertSessionHasErrors('code_inventaire');
        $this->assertSame(1, Equipement::count());
    }

    public function test_un_administrateur_modifie_et_affecte_un_equipement()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        $equipement = Equipement::factory()->create([
            'code_inventaire' => 'PC-A-MODIFIER',
            'marque' => 'Lenovo',
        ]);

        $this->actingAs($admin)->put('/admin/equipements/' . $equipement->id, [
            'nom' => 'Poste Comptabilité',
            'categorie' => 'Unité centrale',
            'code_inventaire' => 'PC-A-MODIFIER',
            'marque' => 'Asus',
            'modele' => 'ProDesk',
            'description' => 'Affecté au service Comptabilité.',
            'statut' => 'En maintenance',
            'id_utilisateur' => $employe->id,
        ])->assertRedirect(route('equipements.index'));

        $equipement->refresh();

        $this->assertSame('Poste Comptabilité', $equipement->nom);
        $this->assertSame('Unité centrale', $equipement->categorie);
        $this->assertSame('Asus', $equipement->marque);
        $this->assertSame('En maintenance', $equipement->statut);
        $this->assertSame($employe->id, $equipement->id_utilisateur);
    }

    public function test_un_equipement_reference_par_une_intervention_ne_peut_pas_etre_supprime()
    {
        $admin = User::factory()->administrateur()->create();

        $equipement = Equipement::factory()->create(['code_inventaire' => 'PC-REFERENCE']);

        Intervention::factory()->create([
            'id_equipement' => $equipement->id,
        ]);

        $response = $this->actingAs($admin)
            ->delete('/admin/equipements/' . $equipement->id);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('equipements', ['id' => $equipement->id]);
    }

    public function test_un_employe_consulte_le_parc_en_lecture_seule()
    {
        $employe = User::factory()->employe()->create();

        Equipement::factory()->create([
            'nom' => 'Poste Lecture Seule',
            'code_inventaire' => 'PC-LECTURE-001',
        ]);

        $response = $this->actingAs($employe)->get('/equipements');

        $response->assertStatus(200);
        $response->assertSee('Poste Lecture Seule');
        $response->assertDontSee('Nouvel équipement');

        $this->actingAs($employe)->get('/admin/equipements')->assertStatus(403);
    }
}
