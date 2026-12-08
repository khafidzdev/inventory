<?php

namespace Tests\Feature;

use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EndToEndJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_end_to_end_journey_from_login_to_reports_and_logout(): void
    {
        $admin = User::create([
            'nama' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'admin@toko.test',
            'password' => Hash::make('password123'),
            'peran' => 'super_admin',
            'aktif' => true,
        ]);

        // 1. Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();

        // 2. Login via POST /login
        $this->post(route('login.post'), [
            'email' => 'admin@toko.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // 3. Create master data: Category, Unit, Product, Supplier, Customer
        $this->post(route('categories.store'), [
            'code' => 'KT0001',
            'name' => 'Minuman',
        ])->assertRedirect(route('categories.index'));
        $category = Category::where('kode', 'KT0001')->firstOrFail();

        $this->post(route('units.store'), [
            'code' => 'PCS',
            'name' => 'Pieces',
        ])->assertRedirect(route('units.index'));
        $unit = Unit::where('kode', 'PCS')->firstOrFail();

        $this->post(route('products.store'), [
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'code' => 'BR0001',
            'sku' => 'SKU-E2E-001',
            'name' => 'Air Mineral 600ml',
            'purchase_price' => 2000,
            'selling_price' => 3500,
            'stock' => 5,
            'expiry_date' => now()->addDays(20)->toDateString(),
            'is_active' => '1',
        ])->assertRedirect(route('products.index'));
        $product = Product::where('kode', 'BR0001')->firstOrFail();

        $this->post(route('suppliers.store'), [
            'code' => 'SP0001',
            'name' => 'PT Distribusi Utama',
            'is_active' => '1',
        ])->assertRedirect(route('suppliers.index'));
        $supplier = Supplier::where('kode', 'SP0001')->firstOrFail();

        $this->post(route('customers.store'), [
            'code' => 'PL0001',
            'name' => 'Budi Santoso',
            'is_active' => '1',
        ])->assertRedirect(route('customers.index'));
        $customer = Customer::where('kode', 'PL0001')->firstOrFail();

        // 4. Purchase restock (+10 stock -> 15)
        $this->post(route('purchases.store'), [
            'supplier_id' => $supplier->id,
            'purchase_date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10,
                    'price' => 2000,
                ],
            ],
        ])->assertRedirect(route('purchases.index'));
        $this->assertEquals(15, $product->fresh()->stok);
        $this->assertEquals(1, Purchase::count());

        // 5. Open cashier shift, checkout POS (-3 stock -> 12), close shift
        $this->post(route('cashier.shift.start'), [
            'starting_cash' => 100000,
        ])->assertRedirect(route('cashier.index'));
        $shift = CashierShift::where('pengguna_id', $admin->id)->where('status', 'open')->firstOrFail();

        $this->post(route('cashier.store'), [
            'customer_id' => $customer->id,
            'payment_method' => 'cash',
            'paid_amount' => 15000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 3,
                ],
            ],
        ])->assertRedirect();
        $this->assertEquals(12, $product->fresh()->stok);
        $this->assertEquals(1, Transaction::count());

        $this->post(route('cashier.shift.end'), [
            'closing_cash' => 110500,
        ])->assertRedirect(route('dashboard'));
        $this->assertEquals('closed', $shift->fresh()->status);

        // 6. Expense category & operational expense
        $this->post(route('expense-categories.store'), [
            'name' => 'Operasional',
            'description' => 'Biaya Operasional Toko',
            'is_active' => '1',
        ])->assertRedirect(route('expense-categories.index'));
        $expenseCategory = ExpenseCategory::where('nama', 'Operasional')->firstOrFail();

        $this->post(route('expenses.store'), [
            'date' => now()->toDateString(),
            'category_id' => $expenseCategory->id,
            'reference_no' => 'EXP-E2E-01',
            'expense_for' => 'Listrik Toko',
            'amount' => 2500,
        ])->assertRedirect(route('expenses.index'));
        $this->assertEquals(1, Expense::count());

        // 7. Verify all reports reflect the end-to-end transactions
        $this->get(route('reports.sales'))->assertOk()->assertSee('10.500');
        $this->get(route('reports.purchases'))->assertOk()->assertSee('PT Distribusi Utama');
        $this->get(route('reports.stock'))->assertOk()->assertSee('Air Mineral 600ml');
        $this->get(route('reports.expired'))->assertOk()->assertSee('Air Mineral 600ml');
        $this->get(route('reports.shifts'))->assertOk()->assertSee('Super Admin');
        $this->get(route('reports.expenses'))->assertOk()->assertSee('Listrik Toko');
        // Gross Profit = (3 * 3500) - (3 * 2000) = 4500; Net Profit = 4500 - 2500 = 2000
        $this->get(route('reports.profit-loss'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('4.500')
            ->assertSee('2.500')
            ->assertSee('2.000');

        // 8. Logout
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
