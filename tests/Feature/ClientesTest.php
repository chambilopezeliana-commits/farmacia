<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_customers(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        Cliente::create(['nombre' => 'María Pérez', 'email' => 'maria@test.com', 'documento' => '102030', 'activo' => true]);

        $response = $this->actingAs($user)->get(route('clientes.index'));

        $response->assertOk()->assertSee('María Pérez');
    }

    public function test_cashier_cannot_access_customers(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($user)->get(route('clientes.index'))->assertStatus(403);
        $this->actingAs($user)->get(route('clientes.create'))->assertStatus(403);
    }

    public function test_admin_can_create_customer(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post(route('clientes.store'), [
            'nombre' => 'Juan Rodríguez',
            'email' => 'juan@test.com',
            'telefono' => '301 555 0102',
            'documento' => '445566',
            'activo' => true,
        ]);

        $response->assertRedirect(route('clientes.index'));
        $this->assertDatabaseHas('clientes', ['email' => 'juan@test.com', 'nombre' => 'Juan Rodríguez']);
    }

    public function test_admin_can_update_customer(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $cliente = Cliente::create(['nombre' => 'Nombre viejo', 'email' => 'viejo@test.com', 'activo' => true]);

        $response = $this->actingAs($user)->put(route('clientes.update', $cliente), [
            'nombre' => 'Nombre nuevo',
            'email' => 'nuevo@test.com',
            'telefono' => null,
            'documento' => '998877',
            'activo' => true,
        ]);

        $response->assertRedirect(route('clientes.index'));
        $this->assertSame('Nombre nuevo', $cliente->fresh()->nombre);
    }

    public function test_admin_can_delete_customer_without_sales(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $cliente = Cliente::create(['nombre' => 'Cliente sin ventas', 'activo' => true]);

        $response = $this->actingAs($user)->delete(route('clientes.destroy', $cliente));

        $response->assertRedirect(route('clientes.index'));
        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
    }

    public function test_admin_cannot_delete_customer_with_sales(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $cliente = Cliente::create(['nombre' => 'Cliente con ventas', 'activo' => true]);

        $sale = $cliente->ventas()->create([
            'sale_number' => 'V-XTEST',
            'user_id' => $user->id,
            'customer_name' => 'Cliente con ventas',
            'payment_method' => 'cash',
            'status' => 'completed',
            'subtotal' => 10,
            'tax' => 0,
            'total' => 10,
        ]);

        $this->assertNotNull($sale);

        $response = $this->actingAs($user)->delete(route('clientes.destroy', $cliente));

        $response->assertRedirect(route('clientes.index'))->assertSessionHas('error');
        $this->assertDatabaseHas('clientes', ['id' => $cliente->id]);
    }
}
