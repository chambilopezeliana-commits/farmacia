<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = now();

        $user = User::updateOrCreate(['email' => 'liana@.com'], [
            'name' => 'Liana',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
        ]);

        DB::table('categories')->upsert([
            ['name' => 'Analgesicos', 'description' => 'Medicamentos para el alivio del dolor.', 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Antibioticos', 'description' => 'Medicamentos para tratar infecciones bacterianas.', 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Vitaminas y suplementos', 'description' => 'Complementos para el cuidado general de la salud.', 'active' => true, 'created_at' => $now, 'updated_at' => $now],
        ], ['name'], ['description', 'active', 'updated_at']);

        $categories = DB::table('categories')->pluck('id', 'name');

        DB::table('medicines')->upsert([
            ['sku' => 'ANA-001', 'name' => 'Paracetamol 500 mg', 'description' => 'Analgesico y antipiretico.', 'price' => 2.50, 'stock' => 120, 'minimum_stock' => 20, 'expiration_date' => '2027-06-30', 'requires_prescription' => false, 'active' => true, 'category_id' => $categories['Analgesicos'], 'created_at' => $now, 'updated_at' => $now],
            ['sku' => 'ANT-001', 'name' => 'Amoxicilina 500 mg', 'description' => 'Antibiotico de amplio espectro.', 'price' => 8.75, 'stock' => 60, 'minimum_stock' => 10, 'expiration_date' => '2027-03-31', 'requires_prescription' => true, 'active' => true, 'category_id' => $categories['Antibioticos'], 'created_at' => $now, 'updated_at' => $now],
            ['sku' => 'VIT-001', 'name' => 'Vitamina C 1 g', 'description' => 'Suplemento alimenticio.', 'price' => 5.00, 'stock' => 80, 'minimum_stock' => 15, 'expiration_date' => '2028-01-31', 'requires_prescription' => false, 'active' => true, 'category_id' => $categories['Vitaminas y suplementos'], 'created_at' => $now, 'updated_at' => $now],
        ], ['sku'], ['name', 'description', 'price', 'stock', 'minimum_stock', 'expiration_date', 'requires_prescription', 'active', 'category_id', 'updated_at']);

        $medicines = DB::table('medicines')->pluck('id', 'sku');
        $paracetamolSubtotal = 2 * 2.50;
        $vitaminSubtotal = 1 * 5.00;

        DB::table('sales')->upsert([
            ['sale_number' => 'V-000001', 'user_id' => $user->id, 'customer_name' => 'Cliente mostrador', 'payment_method' => 'cash', 'status' => 'completed', 'subtotal' => $paracetamolSubtotal + $vitaminSubtotal, 'tax' => 0, 'total' => $paracetamolSubtotal + $vitaminSubtotal, 'created_at' => $now, 'updated_at' => $now],
        ], ['sale_number'], ['user_id', 'customer_name', 'payment_method', 'status', 'subtotal', 'tax', 'total', 'updated_at']);

        $saleId = DB::table('sales')->where('sale_number', 'V-000001')->value('id');
        DB::table('sale_items')->upsert([
            ['sale_id' => $saleId, 'medicine_id' => $medicines['ANA-001'], 'quantity' => 2, 'unit_price' => 2.50, 'subtotal' => $paracetamolSubtotal, 'created_at' => $now, 'updated_at' => $now],
            ['sale_id' => $saleId, 'medicine_id' => $medicines['VIT-001'], 'quantity' => 1, 'unit_price' => 5.00, 'subtotal' => $vitaminSubtotal, 'created_at' => $now, 'updated_at' => $now],
        ], ['sale_id', 'medicine_id'], ['quantity', 'unit_price', 'subtotal', 'updated_at']);
    }
}
