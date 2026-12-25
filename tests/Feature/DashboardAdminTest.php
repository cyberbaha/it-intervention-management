<?php

namespace Tests\Feature;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tableau de bord administrateur — indicateurs de synthèse et filtres de la
 * supervision globale.
 */
class DashboardAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Extrait les compteurs affichés sur les cartes de synthèse.
     *
     * @return array<string, string>
     */
    private function compteursAffiches(string $html): array
    {
        preg_match_all(
            '/data-statut="([^"]+)"[^>]*>([0-9]+)</',
            $html,
            $matches,
            PREG_SET_ORDER
        );

        $compteurs = [];
        foreach ($matches as $match) {
            $compteurs[$match[1]] = $match[2];
        }

        return $compteurs;
    }

    /**
     * Extrait les séries (libellés + valeurs) du graphique camembert.
     *
     * @return array{labels: array<int, string>, values: array<int, int>}
     */
    private function serieCamembert(string $html): array
    {
        preg_match('/const statutLabels = (\[.*?\]);/', $html, $labels);
        preg_match('/const statutValues = (\[.*?\]);/', $html, $values);

        return [
            'labels' => json_decode($labels[1] ?? '[]', true) ?: [],
            'values' => json_decode($values[1] ?? '[]', true) ?: [],
        ];
    }

    private function creerInterventionsParStatut(User $employe, array $parStatut): void
    {
        foreach ($parStatut as $statut => $nombre) {
            Intervention::factory()->count($nombre)->create([
                'statut' => $statut,
                'id_demandeur' => $employe->id,
                'id_technicien' => null,
                'date_resolution' => $statut === 'Terminée' ? now() : null,
            ]);
        }
    }

    public function test_le_tableau_de_bord_affiche_les_indicateurs_de_synthese()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        $this->creerInterventionsParStatut($employe, [
            'En attente' => 3,
            'En cours' => 2,
            'Terminée' => 4,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Vue analytique des interventions');
        $response->assertSee('9 interventions au total');

        $this->assertSame([
            'En attente' => '3',
            'En cours' => '2',
            'Terminée' => '4',
        ], $this->compteursAffiches($response->getContent()));
    }

    public function test_les_cartes_le_camembert_et_le_total_sont_coherents()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        $this->creerInterventionsParStatut($employe, [
            'En attente' => 3,
            'En cours' => 2,
            'Terminée' => 4,
        ]);

        $html = $this->actingAs($admin)->get('/admin/dashboard')->getContent();

        $cartes = $this->compteursAffiches($html);
        $camembert = $this->serieCamembert($html);

        $this->assertSame(array_keys($cartes), $camembert['labels']);
        $this->assertSame(array_values($cartes), array_map('strval', $camembert['values']));

        preg_match('/Vue analytique des interventions\s*—\s*([0-9]+)\s*interventions au total/u', $html, $total);
        $this->assertSame(array_sum(array_map('intval', $cartes)), (int) ($total[1] ?? -1));
        $this->assertSame(Intervention::count(), (int) ($total[1] ?? -1));
    }

    public function test_le_tableau_de_bord_affiche_zero_pour_un_statut_sans_intervention()
    {
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        Intervention::factory()->count(2)->create([
            'statut' => 'En attente',
            'id_demandeur' => $employe->id,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);

        $this->assertSame([
            'En attente' => '2',
            'En cours' => '0',
            'Terminée' => '0',
        ], $this->compteursAffiches($response->getContent()));

        $response->assertSee('2 interventions au total');
    }

    public function test_le_tableau_de_bord_reste_vide_sans_donnee_sans_erreur()
    {
        $admin = User::factory()->administrateur()->create();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('0 interventions au total');
        $response->assertSee('En attente');
    }

    public function test_la_supervision_globale_filtre_par_statut_technicien_et_departement()
    {
        $admin = User::factory()->administrateur()->create();

        $techA = User::factory()->technicien()->create(['nom' => 'Alpha']);
        $techB = User::factory()->technicien()->create(['nom' => 'Bravo']);

        $employeRH = User::factory()->employe()->create(['departement' => 'RH']);
        $employeInfo = User::factory()->employe()->create(['departement' => 'Informatique']);

        Intervention::factory()->create([
            'titre' => 'Demande RH en attente',
            'statut' => 'En attente',
            'id_demandeur' => $employeRH->id,
            'id_technicien' => $techA->id,
        ]);

        Intervention::factory()->create([
            'titre' => 'Demande Info en cours',
            'statut' => 'En cours',
            'id_demandeur' => $employeInfo->id,
            'id_technicien' => $techB->id,
        ]);

        $parStatut = $this->actingAs($admin)->get('/admin/interventions?statut=En+attente');
        $parStatut->assertStatus(200);
        $parStatut->assertSee('Demande RH en attente');
        $parStatut->assertDontSee('Demande Info en cours');

        $parTechnicien = $this->actingAs($admin)->get('/admin/interventions?technicien=' . $techB->id);
        $parTechnicien->assertStatus(200);
        $parTechnicien->assertSee('Demande Info en cours');
        $parTechnicien->assertDontSee('Demande RH en attente');

        $parDepartement = $this->actingAs($admin)->get('/admin/interventions?departement=RH');
        $parDepartement->assertStatus(200);
        $parDepartement->assertSee('Demande RH en attente');
        $parDepartement->assertDontSee('Demande Info en cours');
    }
}
