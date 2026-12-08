<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_and_admin_can_manage_expense_categories_and_expenses(): void
    {
        $admin = User::factory()->create(['peran' => 'super_admin', 'aktif' => true]);
        $staff = User::factory()->create(['peran' => 'warehouse_staff', 'aktif' => true]);

        // Staff creates expense category
        $this->actingAs($staff)->post(route('expense-categories.store'), [
            'name' => 'Operasional',
            'description' => 'Pengeluaran Operasional',
            'is_active' => '1',
        ])->assertRedirect(route('expense-categories.index'));

        $category = ExpenseCategory::where('nama', 'Operasional')->firstOrFail();

        // Staff views category list and creates expense
        $this->actingAs($staff)->get(route('expense-categories.index'))
            ->assertOk()
            ->assertSee('Operasional');

        $this->actingAs($staff)->post(route('expenses.store'), [
            'date' => now()->toDateString(),
            'category_id' => $category->id,
            'reference_no' => 'EXP-001',
            'expense_for' => 'Listrik Toko',
            'amount' => 250000,
            'note' => 'Tagihan bulan ini',
        ])->assertRedirect(route('expenses.index'));

        $expense = Expense::where('biaya_untuk', 'Listrik Toko')->firstOrFail();

        $this->actingAs($staff)->get(route('expenses.index'))
            ->assertOk()
            ->assertSee('Listrik Toko')
            ->assertSee('EXP-001');

        $this->actingAs($staff)->get(route('reports.expenses'))
            ->assertOk()
            ->assertViewIs('dashboards.Laporan.Pengeluaran')
            ->assertSee('Listrik Toko')
            ->assertSee('EXP-001');

        // Staff cannot delete; admin can delete
        $this->actingAs($staff)->delete(route('expenses.destroy', $expense))
            ->assertStatus(302);

        $this->actingAs($admin)->delete(route('expenses.destroy', $expense))
            ->assertRedirect(route('expenses.index'));

        $this->assertDatabaseMissing('biaya_operasional', ['id' => $expense->id]);

        $this->actingAs($admin)->delete(route('expense-categories.destroy', $category))
            ->assertRedirect(route('expense-categories.index'));

        $this->assertDatabaseMissing('kategori_biaya', ['id' => $category->id]);
    }
}
