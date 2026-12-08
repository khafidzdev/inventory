<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_nonexistent_route_renders_custom_404_error_view(): void
    {
        $response = $this->get('/halaman-tidak-ditemukan-xyz');

        $response->assertStatus(404)
            ->assertViewIs('errors.404')
            ->assertSee('404')
            ->assertSee('Halaman yang Anda cari tidak ditemukan.');
    }

    public function test_authenticated_user_sees_back_to_dashboard_on_404(): void
    {
        $user = User::factory()->create(['peran' => 'cashier']);

        $response = $this->actingAs($user)->get('/halaman-tidak-ditemukan-xyz');

        $response->assertStatus(404)
            ->assertViewIs('errors.404')
            ->assertSee('Kembali ke Dashboard');
    }

    public function test_method_not_allowed_renders_fallback_error_view(): void
    {
        $response = $this->post('/');

        $response->assertStatus(405)
            ->assertViewIs('errors.Error')
            ->assertSee('405');
    }
}

