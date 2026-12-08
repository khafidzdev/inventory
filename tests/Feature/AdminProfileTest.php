<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_admin_cannot_access_admin_profile(): void
    {
        $this->get(route('admin.profile'))->assertRedirect(route('login'));

        $cashier = User::factory()->create(['peran' => 'cashier']);
        $this->actingAs($cashier)->get(route('admin.profile'))->assertRedirect(route('dashboard'));

        $staff = User::factory()->create(['peran' => 'warehouse_staff']);
        $this->actingAs($staff)->get(route('admin.profile'))->assertRedirect(route('dashboard'));
    }

    public function test_super_admin_can_view_and_update_profile(): void
    {
        $admin = User::factory()->create([
            'nama' => 'Admin Lama',
            'username' => 'admin_lama',
            'email' => 'adminlama@inventory.com',
            'peran' => 'super_admin',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Admin.Profile')
            ->assertSee('Profile Admin');

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Admin Baru',
            'username' => 'admin_baru',
            'email' => 'adminbaru@inventory.com',
            'phone' => '081234567890',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertRedirect(route('admin.profile'));
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Admin Baru', $admin->nama);
        $this->assertSame('admin_baru', $admin->username);
        $this->assertSame('adminbaru@inventory.com', $admin->email);
        $this->assertSame('081234567890', $admin->no_telepon);
        $this->assertTrue(Hash::check('newpassword', $admin->password));
    }
}

