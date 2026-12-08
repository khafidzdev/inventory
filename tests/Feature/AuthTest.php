<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.Login');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('togglePassword', false);
    }

    public function test_admin_can_login_with_email_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('admin123'),
            'peran' => 'super_admin',
            'no_telepon' => '081234567890',
            'aktif' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@inventory.com',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));

        $dashboardResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertViewIs('dashboards.Admin.Dashboard');
    }

    public function test_non_admin_is_redirected_to_general_dashboard(): void
    {
        $staff = User::create([
            'nama' => 'Staff Gudang',
            'username' => 'staff',
            'email' => 'staff@inventory.com',
            'password' => Hash::make('staff123'),
            'peran' => 'warehouse_staff',
            'no_telepon' => '081234567891',
            'aktif' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'staff@inventory.com',
            'password' => 'staff123',
        ]);

        $this->assertAuthenticatedAs($staff);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $cashier = User::create([
            'nama' => 'Kasir',
            'username' => 'kasir',
            'email' => 'kasir@inventory.com',
            'password' => Hash::make('kasir123'),
            'peran' => 'cashier',
            'no_telepon' => '081234567892',
            'aktif' => true,
        ]);

        $response = $this->actingAs($cashier)->get('/admin/dashboard');

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::create([
            'nama' => 'Nonaktif',
            'username' => 'nonaktif',
            'email' => 'nonaktif@inventory.com',
            'password' => Hash::make('password'),
            'peran' => 'super_admin',
            'no_telepon' => '081234567899',
            'aktif' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'nonaktif@inventory.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('admin123'),
            'peran' => 'super_admin',
            'no_telepon' => '081234567890',
            'aktif' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@inventory.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_logout(): void
    {
        $admin = User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('admin123'),
            'peran' => 'super_admin',
            'no_telepon' => '081234567890',
            'aktif' => true,
        ]);

        $response = $this->actingAs($admin)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_users_view(): void
    {
        $admin = User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('admin123'),
            'peran' => 'super_admin',
            'no_telepon' => '081234567890',
            'aktif' => true,
        ]);

        User::create([
            'nama' => 'Kasir View Test',
            'username' => 'kasir_view_test',
            'email' => 'kasirview@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'cashier',
            'aktif' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertViewIs('dashboards.Pengguna.Pengguna');
        $response->assertSee('dataTable-1');
        $response->assertSee('No');
        $response->assertSee('Nama');
        $response->assertSee('Username');
        $response->assertSee('Email');
        $response->assertSee('Role');
        $response->assertSee('Status');
        $response->assertSee('Action');
        $response->assertSee('Edit');
        $response->assertSee('Delete');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::create([
            'nama' => 'Kasir Aman',
            'username' => 'kasir_aman',
            'email' => 'kasiraman@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'cashier',
            'aktif' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'kasiraman@inventory.com',
                'password' => 'wrong-password',
            ]);
        }

        $blockedResponse = $this->post('/login', [
            'email' => 'kasiraman@inventory.com',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $blockedResponse->assertSessionHasErrors('email');
    }

    public function test_deactivated_logged_in_user_is_logged_out(): void
    {
        $user = User::create([
            'nama' => 'Kasir Dinonaktifkan',
            'username' => 'kasir_nonaktif',
            'email' => 'kasirnonaktif@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'cashier',
            'aktif' => true,
        ]);

        $user->update(['aktif' => false]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }
}
