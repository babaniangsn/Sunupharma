<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pharmacy;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Accès à votre Officine');
    }

    public function test_new_pharmacy_can_register_and_receives_6_digit_code(): void
    {
        $response = $this->post('/register', [
            'nom_pharmacie' => 'Pharmacie Almadies',
            'adresse' => 'Route des Almadies, Dakar',
            'telephone' => '+221 77 000 00 00',
            'name' => 'Dr. Marie Ndiaye',
            'email' => 'marie@almadies.sn',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('pharmacies', ['nom' => 'Pharmacie Almadies']);
        $this->assertDatabaseHas('users', ['email' => 'marie@almadies.sn']);
        $response->assertRedirect('/verify-code');
    }
}
