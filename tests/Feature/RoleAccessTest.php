<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_elu_as_admin_and_edu_as_pharmacist(): void
    {
        $this->seed();

        $this->assertSame('admin', User::where('email', 'elu@gmail.com')->value('role'));

        $educator = User::where('email', 'edu@gmail.com')->first();
        $this->assertNotNull($educator);
        $this->assertSame('cashier', $educator->role);
        $this->assertTrue($educator->isCashier());
    }

    public function test_admin_user_can_access_inventory(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('medicamentos.index'));

        $response->assertOk()->assertSee('Medicamentos');
    }

    public function test_admin_user_can_access_customers(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('clientes.index'));

        $response->assertOk()->assertSee('clientes');
    }

    public function test_cashier_user_cannot_access_inventory(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $response = $this->actingAs($user)->get(route('medicamentos.index'));

        $response->assertStatus(403);
    }

    public function test_cashier_user_cannot_access_customers(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $response = $this->actingAs($user)->get(route('clientes.index'));

        $response->assertStatus(403);
    }

    public function test_cashier_user_can_access_sales(): void
    {
        $user = User::factory()->create(['role' => 'cashier']);

        $response = $this->actingAs($user)->get(route('ventas.index'));

        $response->assertOk()->assertSee('Ventas');
    }

    public function test_admin_user_can_access_sales(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('ventas.index'));

        $response->assertOk()->assertSee('Ventas');
    }
}
