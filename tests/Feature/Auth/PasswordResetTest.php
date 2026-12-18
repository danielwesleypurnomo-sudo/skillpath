<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_sso_password_help_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Bantuan Kata Sandi SSO');
    }

    public function test_local_password_reset_post_is_disabled_under_sso(): void
    {
        $response = $this->post('/forgot-password', ['email' => 'user@example.com']);

        $response->assertStatus(405);
    }
}
