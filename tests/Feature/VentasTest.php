<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Cliente;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VentasTest extends TestCase
{
    use RefreshDatabase;

    private function makeMedicine(string $sku = 'ANA-001', int $stock = 10, float $price = 2.50): Medicine
    {
        $category = Category::create(['name' => 'Analgésicos', 'active' => true]);

        return Medicine::create([
            'sku' => $sku,
            'name' => 'Paracetamol 500 mg',
            'price' => $price,
            'stock' => $stock,
            'minimum_stock' => 2,
            'active' => true,
            'category_id' => $category->id,
        ]);
    }

    public function test_cashier_can_view_sales_index(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($user)->get(route('ventas.index'))->assertOk();
    }

    public function test_cashier_can_register_a_sale_and_deduct_stock(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $medicine = $this->makeMedicine();

        $response = $this->actingAs($user)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'items' => [
                ['medicine_id' => $medicine->id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('sales', [
            'sale_number' => 'V-000001',
            'status' => 'completed',
            'total' => 5.00,
        ]);

        $sale = app(Sale::class)->where('sale_number', 'V-000001')->first();
        $this->assertSame(1, $sale->saleItems()->count());
        $this->assertSame(8, $medicine->fresh()->stock);
    }

    public function test_sale_uses_selected_customer(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $medicine = $this->makeMedicine();
        $cliente = Cliente::create(['nombre' => 'Laura Gómez', 'activo' => true]);

        $this->actingAs($user)->post(route('ventas.store'), [
            'customer_id' => $cliente->id,
            'payment_method' => 'card',
            'items' => [
                ['medicine_id' => $medicine->id, 'quantity' => 1],
            ],
        ]);

        $this->assertDatabaseHas('sales', [
            'customer_id' => $cliente->id,
            'customer_name' => 'Laura Gómez',
            'payment_method' => 'card',
        ]);
    }

    public function test_sale_fails_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);
        $medicine = $this->makeMedicine('ANA-002', stock: 1);

        $response = $this->actingAs($user)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'items' => [
                ['medicine_id' => $medicine->id, 'quantity' => 5],
            ],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_sale_requires_items(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $response = $this->actingAs($user)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'items' => [],
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_admin_can_annul_sale_and_stock_is_restored(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $medicine = $this->makeMedicine();

        $this->actingAs($admin)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'items' => [
                ['medicine_id' => $medicine->id, 'quantity' => 2],
            ],
        ])->assertRedirect();

        $sale = app(Sale::class)->where('sale_number', 'V-000001')->firstOrFail();
        $this->assertSame(8, $medicine->fresh()->stock);

        $response = $this->actingAs($admin)->delete(route('ventas.destroy', $sale));

        $response->assertRedirect(route('ventas.show', $sale))->assertSessionHas('success');
        $this->assertSame('cancelled', $sale->fresh()->status);
        $this->assertSame(10, $medicine->fresh()->stock);
    }

    public function test_admin_can_create_brand_new_product_from_sale(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'new_products' => [
                [
                    'name' => 'Vitamina E 400 UI',
                    'price' => '9.99',
                    'quantity' => 3,
                    'sku' => 'VIT-100',
                ],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('medicines', [
            'sku' => 'VIT-100',
            'name' => 'Vitamina E 400 UI',
            'price' => 9.99,
            'stock' => 0,
        ]);

        $medicine = Medicine::where('sku', 'VIT-100')->firstOrFail();
        $this->assertSame(0, $medicine->stock);
        $this->assertSame(1, $medicine->batches()->count());

        $this->assertDatabaseHas('sales', [
            'total' => 29.97,
            'status' => 'completed',
        ]);
    }

    public function test_cashier_cannot_create_new_product_from_sale(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $response = $this->actingAs($cashier)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'new_products' => [
                ['name' => 'Producto no permitido', 'price' => '5.00', 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseCount('medicines', 0);
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_cashier_cannot_annul_a_sale(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $medicine = $this->makeMedicine();

        $this->actingAs($admin)->post(route('ventas.store'), [
            'payment_method' => 'cash',
            'items' => [
                ['medicine_id' => $medicine->id, 'quantity' => 1],
            ],
        ]);

        $sale = app(Sale::class)->firstOrFail();

        $this->actingAs($cashier)->delete(route('ventas.destroy', $sale))->assertStatus(403);
    }
}
