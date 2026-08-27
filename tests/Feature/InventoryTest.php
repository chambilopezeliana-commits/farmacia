<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_inventory(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $category = Category::create(['name' => 'Analgesicos', 'active' => true]);
        Medicine::create(['sku' => 'ANA-001', 'name' => 'Paracetamol', 'price' => 2.50, 'stock' => 4, 'minimum_stock' => 5, 'active' => true, 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('medicines.index'));

        $response->assertOk()->assertSee('Paracetamol')->assertSee('ANA-001');
    }

    public function test_inventory_filters_low_stock_medicines(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $category = Category::create(['name' => 'Vitaminas', 'active' => true]);
        Medicine::create(['sku' => 'LOW-001', 'name' => 'Stock bajo', 'price' => 1, 'stock' => 1, 'minimum_stock' => 2, 'active' => true, 'category_id' => $category->id]);
        Medicine::create(['sku' => 'OK-001', 'name' => 'Stock normal', 'price' => 1, 'stock' => 10, 'minimum_stock' => 2, 'active' => true, 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('medicines.index', ['stock' => 'low']));

        $response->assertOk()->assertSee('Stock bajo')->assertDontSee('Stock normal');
    }
}
