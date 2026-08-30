<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriasTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_categories(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        Category::create(['name' => 'Analgésicos', 'description' => 'Para el dolor.', 'active' => true]);

        $response = $this->actingAs($user)->get(route('categorias.index'));

        $response->assertOk()->assertSee('Analgésicos');
    }

    public function test_cashier_cannot_access_categories(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($user)->get(route('categorias.index'))->assertStatus(403);
    }

    public function test_admin_can_create_category(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post(route('categorias.store'), [
            'name' => 'Antialérgicos',
            'description' => 'Medicamentos para alergias.',
            'active' => true,
        ]);

        $response->assertRedirect(route('categorias.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Antialérgicos']);
    }

    public function test_category_name_must_be_unique(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        Category::create(['name' => 'Analgésicos', 'active' => true]);

        $response = $this->actingAs($user)->post(route('categorias.store'), [
            'name' => 'Analgésicos',
            'active' => true,
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Vacía', 'active' => true]);

        $response = $this->actingAs($user)->delete(route('categorias.destroy', $category));

        $response->assertRedirect(route('categorias.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_category_with_medicines(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Ocupada', 'active' => true]);
        Medicine::create(['sku' => 'CAT-001', 'name' => 'Medicamento', 'price' => 1.00, 'stock' => 5, 'minimum_stock' => 1, 'active' => true, 'category_id' => $category->id]);

        $response = $this->actingAs($user)->delete(route('categorias.destroy', $category));

        $response->assertRedirect(route('categorias.index'))->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
