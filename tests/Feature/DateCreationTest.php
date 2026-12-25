<?php

namespace Tests\Feature;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Régression — la date affichée dans la colonne « Créée le » doit être
 * date_creation (date métier de la demande) sur toutes les pages : tableau
 * de bord technicien, « Mes demandes », supervision administrateur et fiche
 * d'une intervention. Elle ne doit jamais provenir de created_at.
 */
class DateCreationTest extends TestCase
{
    use RefreshDatabase;

    private function dateAfficheePour(string $html, int $interventionId): ?string
    {
        $ancre = '/interventions/' . $interventionId . '"';
        $pos = strpos($html, $ancre);

        if ($pos === false) {
            return null;
        }

        $debutLigne = strrpos(substr($html, 0, $pos), '<tr>');
        $finLigne = strpos($html, '</tr>', $pos);

        if ($debutLigne === false || $finLigne === false) {
            return null;
        }

        $ligne = substr($html, $debutLigne, $finLigne - $debutLigne);

        if (preg_match('/class="text-nowrap">\s*(\d{2}\/\d{2}\/\d{4})\s*</', $ligne, $dm)) {
            return $dm[1];
        }

        return null;
    }

    public function test_la_date_affichee_est_date_creation_sur_toutes_les_pages()
    {
        $technicien = User::factory()->technicien()->create();
        $employe = User::factory()->employe()->create();
        $admin = User::factory()->administrateur()->create();

        $dateMetier = now()->subDays(5)->startOfDay();

        $intervention = Intervention::factory()->create([
            'statut' => 'En cours',
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
            'date_creation' => $dateMetier,
            'date_resolution' => null,
        ]);

        $attendu = $dateMetier->format('d/m/Y');
        $interdit = $intervention->created_at->format('d/m/Y');

        $this->assertNotSame(
            $interdit,
            $attendu,
            'Le test est invalide si date_creation et created_at tombent le même jour.'
        );

        $tech = $this->actingAs($technicien)->get('/technicien/interventions');
        $tech->assertStatus(200);
        $this->assertSame($attendu, $this->dateAfficheePour($tech->getContent(), $intervention->id));

        $mes = $this->actingAs($employe)->get('/interventions');
        $mes->assertStatus(200);
        $this->assertSame($attendu, $this->dateAfficheePour($mes->getContent(), $intervention->id));

        $accueil = $this->actingAs($employe)->get('/dashboard');
        $accueil->assertStatus(200);
        $this->assertSame($attendu, $this->dateAfficheePour($accueil->getContent(), $intervention->id));

        $sup = $this->actingAs($admin)->get('/admin/interventions');
        $sup->assertStatus(200);
        $this->assertSame($attendu, $this->dateAfficheePour($sup->getContent(), $intervention->id));

        $fiche = $this->actingAs($technicien)->get(route('interventions.show', $intervention));
        $fiche->assertStatus(200);
        $fiche->assertSee('Créée le :</strong> ' . $dateMetier->format('d/m/Y H:i'), false);
    }

    public function test_le_dashboard_technicien_et_la_supervision_admin_affichent_la_meme_date()
    {
        $technicien = User::factory()->technicien()->create();
        $admin = User::factory()->administrateur()->create();
        $employe = User::factory()->employe()->create();

        $interventions = Intervention::factory()->count(3)->create([
            'statut' => 'En cours',
            'id_demandeur' => $employe->id,
            'id_technicien' => $technicien->id,
            'date_creation' => now()->subDays(7)->startOfDay(),
            'date_resolution' => null,
        ]);

        $htmlTech = $this->actingAs($technicien)->get('/technicien/interventions')->getContent();
        $htmlAdmin = $this->actingAs($admin)->get('/admin/interventions')->getContent();

        foreach ($interventions as $intervention) {
            $this->assertSame(
                $this->dateAfficheePour($htmlAdmin, $intervention->id),
                $this->dateAfficheePour($htmlTech, $intervention->id),
                'Les dates doivent être identiques pour l\'intervention #' . $intervention->id
            );
        }
    }

    public function test_une_intervention_nouvelle_porte_la_date_de_creation_et_non_created_at()
    {
        $employe = User::factory()->employe()->create();

        $this->actingAs($employe)->post('/interventions', [
            'titre' => 'Demande de régression date_creation',
            'description' => 'Vérifie la date affichée après création.',
            'priorite' => 'Moyenne',
        ]);

        $intervention = Intervention::where('titre', 'Demande de régression date_creation')->firstOrFail();

        $this->assertNotNull($intervention->date_creation);
        $this->assertSame(now()->format('d/m/Y'), $intervention->date_creation->format('d/m/Y'));

        $fiche = $this->actingAs($employe)->get(route('interventions.show', $intervention));
        $fiche->assertStatus(200);
        $fiche->assertSee('Créée le :</strong> ' . $intervention->date_creation->format('d/m/Y H:i'), false);
    }
}
