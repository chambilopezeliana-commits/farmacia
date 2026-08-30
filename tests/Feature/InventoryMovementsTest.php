<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryMovementsTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'admin'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function makeMedicine(string $sku = 'ANA-001', int $stock = 10, ?string $expiration = null): Medicine
    {
        $category = Category::create(['name' => 'Analgésicos', 'active' => true]);

        $medicine = Medicine::create([
            'sku' => $sku,
            'name' => 'Paracetamol 500 mg',
            'price' => 2.50,
            'stock' => $stock,
            'minimum_stock' => 2,
            'active' => true,
            'category_id' => $category->id,
            'expiration_date' => $expiration,
        ]);

        if ($stock > 0) {
            $medicine->batches()->create([
                'batch_number' => 'LOTE-BASE-'.$sku,
                'quantity' => $stock,
                'expiration_date' => $expiration,
                'received_at' => now(),
                'notes' => 'Lote inicial de prueba',
            ]);
        }

        return $medicine;
    }

    public function test_admin_can_view_inventory_resume(): void
    {
        $user = $this->makeUser();
        $this->makeMedicine();

        $response = $this->actingAs($user)->get(route('inventario.index'));

        $response->assertOk()->assertSee('Inventario')->assertSee('Productos')->assertSee('Medicamentos');
    }

    public function test_cashier_cannot_access_inventory_area(): void
    {
        $user = $this->makeUser('cashier');
        $this->makeMedicine();

        $this->actingAs($user)->get(route('inventario.index'))->assertStatus(403);
        $this->actingAs($user)->get(route('inventario.movements'))->assertStatus(403);
        $this->actingAs($user)->get(route('inventario.lotes'))->assertStatus(403);
        $this->actingAs($user)->get(route('inventario.entries.create'))->assertStatus(403);
        $this->actingAs($user)->get(route('inventario.exits.create'))->assertStatus(403);
    }

    public function test_inventory_entry_increases_stock_and_creates_batch(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine();

        $response = $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 25,
            'batch_number' => 'LOTE-E2026',
            'purchase_price' => 1.40,
            'expiration_date' => now()->addMonths(6)->format('Y-m-d'),
            'supplier_name' => 'Distribuidora Vital',
            'reason' => 'compra',
            'notes' => 'Compra #1234',
        ]);

        $response->assertRedirect();

        $this->assertSame(35, $medicine->fresh()->stock);
        $this->assertDatabaseHas('medicine_batches', [
            'medicine_id' => $medicine->id,
            'batch_number' => 'LOTE-E2026',
            'quantity' => 25,
            'supplier_name' => 'Distribuidora Vital',
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'medicine_id' => $medicine->id,
            'type' => 'entry',
            'quantity' => 25,
            'reason' => 'compra',
        ]);
    }

    public function test_inventory_entry_accumulates_on_existing_batch(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine();

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 10,
            'batch_number' => 'LOTE-ACUM',
            'reason' => 'recepcion',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 5,
            'batch_number' => 'LOTE-ACUM',
            'reason' => 'recepcion',
        ])->assertRedirect();

        $this->assertSame(25, $medicine->fresh()->stock);
        $this->assertSame(15, $medicine->batches()->where('batch_number', 'LOTE-ACUM')->first()->quantity);
        $this->assertSame(2, $medicine->inventoryMovements()->where('type', 'entry')->count());
    }

    public function test_inventory_exit_deducts_stock_with_fefo(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine(stock: 0);

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 10,
            'batch_number' => 'LOTE-F1',
            'expiration_date' => now()->addDays(10)->format('Y-m-d'),
            'reason' => 'recepcion',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 15,
            'batch_number' => 'LOTE-F2',
            'expiration_date' => now()->addDays(60)->format('Y-m-d'),
            'reason' => 'recepcion',
        ])->assertRedirect();

        $response = $this->actingAs($user)->post(route('inventario.exits.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 12,
            'reason' => 'merma',
            'notes' => 'Producto dañado',
        ]);

        $response->assertRedirect();

        $this->assertSame(13, $medicine->fresh()->stock);
        $this->assertSame(0, $medicine->batches()->where('batch_number', 'LOTE-F1')->first()->quantity);
        $this->assertSame(13, $medicine->batches()->where('batch_number', 'LOTE-F2')->first()->quantity);
        $this->assertDatabaseHas('inventory_movements', [
            'medicine_id' => $medicine->id,
            'type' => 'exit',
            'quantity' => 10,
            'reason' => 'merma',
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'medicine_id' => $medicine->id,
            'type' => 'exit',
            'quantity' => 2,
            'reason' => 'merma',
        ]);
    }

    public function test_inventory_exit_fails_without_enough_stock(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine(stock: 3);

        $response = $this->actingAs($user)->post(route('inventario.exits.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 5,
            'reason' => 'merma',
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertSame(3, $medicine->fresh()->stock);
    }

    public function test_inventory_entry_requires_valid_medicine_and_quantity(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine();

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => 9999,
            'quantity' => 1,
            'reason' => 'compra',
        ])->assertSessionHasErrors('medicine_id');

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 0,
            'reason' => 'compra',
        ])->assertSessionHasErrors('quantity');
    }

    public function test_movements_page_shows_and_filters_history(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine();

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 10,
            'reason' => 'compra',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('inventario.exits.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 2,
            'reason' => 'merma',
        ])->assertRedirect();

        $this->actingAs($user)->get(route('inventario.movements'))
            ->assertOk()
            ->assertSee('Compra')
            ->assertSee('Merma');

        $this->actingAs($user)->get(route('inventario.movements', ['type' => 'entry']))
            ->assertOk()
            ->assertSee('Compra')
            ->assertDontSee('Merma');
    }

    public function test_batches_page_lists_batches_with_filters(): void
    {
        $user = $this->makeUser();
        $medicine = $this->makeMedicine();

        $this->actingAs($user)->post(route('inventario.entries.store'), [
            'medicine_id' => $medicine->id,
            'quantity' => 10,
            'batch_number' => 'LOTE-LISTA',
            'expiration_date' => now()->addDays(400)->format('Y-m-d'),
            'reason' => 'recepcion',
        ])->assertRedirect();

        $response = $this->actingAs($user)->get(route('inventario.lotes', ['search' => 'LOTE-LISTA']));

        $response->assertOk()->assertSee('LOTE-LISTA');

        $this->actingAs($user)->get(route('inventario.lotes', ['status' => 'vigente']))
            ->assertOk()
            ->assertSee('LOTE-LISTA');
    }
}
