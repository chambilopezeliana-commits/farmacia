<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;
use App\Services\InventoryStockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_inventory(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $category = Category::create(['name' => 'Analgésicos', 'active' => true]);
        Medicine::create(['sku' => 'ANA-001', 'name' => 'Paracetamol', 'price' => 2.50, 'stock' => 4, 'minimum_stock' => 5, 'active' => true, 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('medicamentos.index'));

        $response->assertOk()->assertSee('Paracetamol')->assertSee('ANA-001');
    }

    public function test_inventory_filters_low_stock_medicines(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $category = Category::create(['name' => 'Vitaminas', 'active' => true]);
        Medicine::create(['sku' => 'LOW-001', 'name' => 'Stock bajo', 'price' => 1, 'stock' => 1, 'minimum_stock' => 2, 'active' => true, 'category_id' => $category->id]);
        Medicine::create(['sku' => 'OK-001', 'name' => 'Stock normal', 'price' => 1, 'stock' => 10, 'minimum_stock' => 2, 'active' => true, 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('medicamentos.index', ['stock' => 'low']));

        $response->assertOk()->assertSee('Stock bajo')->assertDontSee('Stock normal');
    }

    public function test_authenticated_user_can_view_inventory_in_spanish_route(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $category = Category::create(['name' => 'Analgésicos', 'active' => true]);
        Medicine::create(['sku' => 'ESP-001', 'name' => 'Ibuprofeno', 'price' => 3.50, 'stock' => 6, 'minimum_stock' => 2, 'active' => true, 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('medicamentos.index'));

        $response->assertOk()->assertSee('Ibuprofeno')->assertSee('ESP-001');
    }

    public function test_it_tracks_lot_entries_and_uses_fefo_for_stock_outs(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $category = Category::create(['name' => 'Antibióticos', 'active' => true]);
        $medicine = Medicine::create([
            'sku' => 'LOT-001',
            'name' => 'Amoxicilina',
            'price' => 4.50,
            'stock' => 0,
            'minimum_stock' => 5,
            'active' => true,
            'category_id' => $category->id,
        ]);

        InventoryStockService::registerEntry($medicine, [
            'batch_number' => 'A100',
            'quantity' => 10,
            'purchase_price' => 2.30,
            'expiration_date' => now()->addDays(15),
            'supplier_name' => 'Distribuidor Uno',
        ], $user);

        InventoryStockService::registerEntry($medicine, [
            'batch_number' => 'B200',
            'quantity' => 15,
            'purchase_price' => 2.40,
            'expiration_date' => now()->addDays(60),
            'supplier_name' => 'Distribuidor Dos',
        ], $user);

        $this->assertSame(25, $medicine->fresh()->stock);

        InventoryStockService::registerExit($medicine, 12, $user);

        $firstBatch = $medicine->batches()->where('batch_number', 'A100')->first();
        $secondBatch = $medicine->batches()->where('batch_number', 'B200')->first();

        $this->assertSame(0, $firstBatch->quantity);
        $this->assertSame(13, $secondBatch->quantity);
        $this->assertSame(13, $medicine->fresh()->stock);
    }

    public function test_it_updates_the_medicine_image_url(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $category = Category::create(['name' => 'Analgésicos', 'active' => true]);
        $medicine = Medicine::create([
            'sku' => 'IMG-001',
            'name' => 'Ibuprofeno',
            'price' => 3.50,
            'stock' => 6,
            'minimum_stock' => 2,
            'active' => true,
            'category_id' => $category->id,
            'image_url' => 'https://example.com/old.jpg',
        ]);

        $response = $this->actingAs($user)->put(route('medicamentos.update', $medicine), [
            'sku' => 'IMG-001',
            'name' => 'Ibuprofeno',
            'price' => 3.50,
            'stock' => 6,
            'minimum_stock' => 2,
            'category_id' => $category->id,
            'image_url' => 'https://example.com/new.jpg',
            'active' => true,
            'requires_prescription' => false,
        ]);

        $response->assertRedirect(route('medicamentos.index'));
        $this->assertSame('https://example.com/new.jpg', $medicine->fresh()->image_url);
    }

    public function test_it_uploads_an_image_for_each_medicine(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $category = Category::create(['name' => 'Antialérgicos', 'active' => true]);

        $tempPath = tempnam(sys_get_temp_dir(), 'med');
        file_put_contents($tempPath, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAF'.'c0G6AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJ0UkG'.'AAAAAQY0J0gAAAAAAgI9JwAAQAAABJRU5ErkJggg=='));
        $file = new UploadedFile($tempPath, 'cetirizina.jpg', 'image/jpeg', null, true);

        $response = $this->actingAs($user)->post(route('medicamentos.store'), [
            'sku' => 'IMG-002',
            'name' => 'Cetirizina',
            'price' => 5.25,
            'stock' => 8,
            'minimum_stock' => 2,
            'category_id' => $category->id,
            'image' => $file,
            'active' => true,
            'requires_prescription' => false,
        ]);

        $response->assertRedirect(route('medicamentos.index'));
        $medicine = Medicine::where('sku', 'IMG-002')->firstOrFail();

        $this->assertNotNull($medicine->image_url);
        $this->assertStringContainsString('medicines/', $medicine->image_url);
        $this->assertTrue(Storage::disk('public')->exists(str_replace('/storage/', '', $medicine->image_url)));
    }
}
