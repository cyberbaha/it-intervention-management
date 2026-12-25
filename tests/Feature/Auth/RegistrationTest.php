<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_screen_is_not_available()
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_public_registration_endpoint_is_not_available()
    {
        $this->post('/register', [
            'nom' => 'Test',
            'prenom' => 'Utilisateur',
            'email' => 'test@example.com',
            'password' => 'fixture-password-123',
            'password_confirmation' => 'fixture-password-123',
        ])->assertNotFound();

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_login_page_does_not_link_to_public_registration()
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertDontSee('Pas encore de compte');
    }
}
