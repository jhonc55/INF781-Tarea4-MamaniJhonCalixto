<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CaptchaAlternativeTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_is_rejected_without_turnstile_token(): void
    {
        $response = $this->post('/register', [
            'name' => 'Usuario Prueba',
            'email' => 'rechazado@test.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
    }

    public function test_registration_is_accepted_with_valid_turnstile_token(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' =>
                Http::response([
                    'success' => true,
                ], 200),
        ]);

        $response = $this->post('/register', [
            'name' => 'Usuario Valido',
            'email' => 'valido@test.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'cf-turnstile-response' => 'token-falso-para-test',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'valido@test.com',
        ]);
    }
}