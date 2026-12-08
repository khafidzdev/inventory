<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackupDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_admin_cannot_download_database_backup(): void
    {
        $this->get(route('admin.backup-database'))->assertRedirect(route('login'));

        $cashier = User::factory()->create(['peran' => 'cashier']);
        $this->actingAs($cashier)->get(route('admin.backup-database'))->assertRedirect(route('dashboard'));

        $staff = User::factory()->create(['peran' => 'warehouse_staff']);
        $this->actingAs($staff)->get(route('admin.backup-database'))->assertRedirect(route('dashboard'));
    }

    public function test_super_admin_can_download_sql_database_backup(): void
    {
        $admin = User::factory()->create([
            'nama' => 'Admin Utama',
            'peran' => 'super_admin',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.backup-database'));

        $response->assertStatus(200);
        $disposition = (string) $response->headers->get('content-disposition');
        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString('.sql', $disposition);

        $content = $response->streamedContent();
        $this->assertStringContainsString('CREATE TABLE `pengguna`', $content);
        $this->assertStringContainsString('INSERT INTO `pengguna`', $content);
        $this->assertStringContainsString('Admin Utama', $content);
    }
}

