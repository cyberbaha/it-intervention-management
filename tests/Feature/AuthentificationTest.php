<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * T01 / T02 — Authentification, redirection selon le rôle, refus des
 * identifiants invalides et protection des pages pour les visiteurs.
 */
class AuthentificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_T01_la_page_de_connexion_est_accessible()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Connexion', false);
    }

    public function test_T01_un_employe_authentifie_accede_a_son_espace()
    {
        $employe = User::factory()->employe()->create([
            'email' => 'employe.t01@demo.local',
        ]);

        $response = $this->post('/login', [
            'email' => $employe->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($employe);

        $this->get('/dashboard')->assertStatus(200);
    }

    public function test_T01_un_technicien_est_redirige_vers_son_tableau_de_bord()
    {
        $technicien = User::factory()->technicien()->create([
            'email' => 'tech.t01@demo.local',
        ]);

        $response = $this->post('/login', [
            'email' => $technicien->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/technicien/interventions');
        $this->assertAuthenticatedAs($technicien);
    }

    public function test_T01_un_administrateur_est_redirige_vers_le_tableau_de_bord_analytique()
    {
        $admin = User::factory()->administrateur()->create([
            'email' => 'admin.t01@demo.local',
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_T02_un_mot_de_passe_invalide_est_refuse()
    {
        $employe = User::factory()->employe()->create([
            'email' => 'mauvais.mdp@demo.local',
        ]);

        $response = $this->post('/login', [
            'email' => $employe->email,
            'password' => 'mauvais-mot-de-passe',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_T02_un_email_inconnu_est_refuse()
    {
        $response = $this->post('/login', [
            'email' => 'inconnu@demo.local',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_un_visiteur_non_authentifie_est_redirige_vers_la_connexion()
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/interventions')->assertRedirect('/login');
        $this->get('/technicien/interventions')->assertRedirect('/login');
        $this->get('/admin/interventions')->assertRedirect('/login');
    }
}
