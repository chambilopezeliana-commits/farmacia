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

        $systemUser = User::updateOrCreate(['email' => 'elu@gmail.com'], [
            'name' => 'Elu',
            'role' => 'admin',
            'email_verified_at' => $now,
            'password' => Hash::make('elu123'),
        ]);

        User::updateOrCreate(['email' => 'edu@gmail.com'], [
            'name' => 'Farmacéutico Vendedor',
            'role' => 'cashier',
            'email_verified_at' => $now,
            'password' => Hash::make('edu123'),
        ]);

        User::updateOrCreate(['email' => 'admin@farmacia-vital.com'], [
            'name' => 'Administrador',
            'role' => 'admin',
            'email_verified_at' => $now,
            'password' => Hash::make('admin123'),
        ]);

        // Repara categorías que quedaron con doble codificación (mojibake) en instalaciones previas:
        // si existe la fila con nombre correcto, migra sus medicamentos y elimina la duplicada.
        $fixCategory = function (string $bad, string $good) use ($now): void {
            $badId = DB::table('categories')->where('name', $bad)->value('id');
            $goodId = DB::table('categories')->where('name', $good)->value('id');

            if (! $badId) {
                return;
            }

            if ($goodId) {
                if ($badId !== $goodId) {
                    DB::table('medicines')->where('category_id', $badId)->update(['category_id' => $goodId, 'updated_at' => $now]);
                    DB::table('categories')->where('id', $badId)->delete();
                }
            } else {
                DB::table('categories')->where('id', $badId)->update(['name' => $good, 'updated_at' => $now]);
            }
        };

        $fixCategory('AnalgÃ©sicos', 'Analgésicos');
        $fixCategory('AntibiÃ³ticos', 'Antibióticos');

        $categories = [
            ['name' => 'Analgésicos', 'description' => 'Medicamentos para el alivio del dolor y la fiebre.'],
            ['name' => 'Antibióticos', 'description' => 'Medicamentos para tratar infecciones bacterianas.'],
            ['name' => 'Vitaminas y suplementos', 'description' => 'Complementos para el cuidado general de la salud.'],
            ['name' => 'Antigripales y respiratorios', 'description' => 'Alivio de síntomas de gripe, resfrío y afecciones respiratorias.'],
            ['name' => 'Antihistamínicos', 'description' => 'Para alergias, rinitis y urticaria.'],
            ['name' => 'Digestivos y antiácidos', 'description' => 'Para acidez, indigestión, náuseas y malestar estomacal.'],
            ['name' => 'Antiparasitarios', 'description' => 'Tratamiento de parásitos intestinales.'],
            ['name' => 'Dermatológicos', 'description' => 'Cremas y ungüentos para el cuidado de la piel.'],
            ['name' => 'Cardiovasculares', 'description' => 'Para el control de la presión arterial y el corazón.'],
            ['name' => 'Antidiabéticos', 'description' => 'Medicamentos para el control de la diabetes.'],
            ['name' => 'Oftálmicos', 'description' => 'Gotas y soluciones para los ojos.'],
            ['name' => 'Antitusivos y expectorantes', 'description' => 'Jarabes y presentaciones para la tos.'],
            ['name' => 'Antiinflamatorios', 'description' => 'Para reducir inflamación, dolor articular y muscular.'],
            ['name' => 'Relajantes musculares', 'description' => 'Para contracturas y espasmos musculares.'],
            ['name' => 'Salud ósea y articular', 'description' => 'Suplementos para huesos y articulaciones.'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name']],
                ['description' => $category['description'], 'active' => true, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $categoriesById = DB::table('categories')->pluck('id', 'name');

        $img = fn (string $id) => 'https://images.unsplash.com/photo-'.$id.'?auto=format&fit=crop&w=900&q=80';

        $medicines = [
            // Analgésicos
            ['sku' => 'ANA-001', 'name' => 'Paracetamol 500 mg', 'description' => 'Analgésico y antipirético para el alivio del dolor y la fiebre.', 'price' => 3.50, 'stock' => 120, 'minimum_stock' => 20, 'expiration_date' => '2027-06-30', 'requires_prescription' => false, 'category' => 'Analgésicos', 'image' => $img('1607619056574-7b8d3ee536b2')],
            ['sku' => 'ANA-002', 'name' => 'Ibuprofeno 400 mg', 'description' => 'Antiinflamatorio no esteroide para inflamación y dolor.', 'price' => 4.50, 'stock' => 100, 'minimum_stock' => 15, 'expiration_date' => '2027-12-31', 'requires_prescription' => false, 'category' => 'Analgésicos', 'image' => $img('1607619056574-7b8d3ee536b2')],
            ['sku' => 'ANA-003', 'name' => 'Naproxeno 500 mg', 'description' => 'Analgésico y antiinflamatorio de acción prolongada.', 'price' => 8.50, 'stock' => 85, 'minimum_stock' => 18, 'expiration_date' => '2027-05-20', 'requires_prescription' => false, 'category' => 'Analgésicos', 'image' => $img('1607619056574-7b8d3ee536b2')],
            ['sku' => 'ANA-004', 'name' => 'Dipirona 500 mg', 'description' => 'Analgésico y antipirético de acción rápida.', 'price' => 5.00, 'stock' => 150, 'minimum_stock' => 30, 'expiration_date' => '2027-08-25', 'requires_prescription' => false, 'category' => 'Analgésicos', 'image' => $img('1584308666744-24d5c474f2ae')],
            ['sku' => 'ANA-005', 'name' => 'Aspirina 500 mg', 'description' => 'Analgésico y antiagregante plaquetario.', 'price' => 4.00, 'stock' => 130, 'minimum_stock' => 25, 'expiration_date' => '2027-10-15', 'requires_prescription' => false, 'category' => 'Analgésicos', 'image' => $img('1584308666744-24d5c474f2ae')],
            // Antibióticos
            ['sku' => 'ANT-001', 'name' => 'Amoxicilina 500 mg', 'description' => 'Antibiótico de amplio espectro para infecciones bacterianas.', 'price' => 15.00, 'stock' => 60, 'minimum_stock' => 10, 'expiration_date' => '2027-03-31', 'requires_prescription' => true, 'category' => 'Antibióticos', 'image' => $img('1584515933487-779824d29309')],
            ['sku' => 'ANT-002', 'name' => 'Azitromicina 500 mg', 'description' => 'Antibiótico macrólido de espectro amplio.', 'price' => 35.00, 'stock' => 45, 'minimum_stock' => 8, 'expiration_date' => '2027-09-15', 'requires_prescription' => true, 'category' => 'Antibióticos', 'image' => $img('1576091160550-2173dba999ef')],
            ['sku' => 'ANT-003', 'name' => 'Ciprofloxacino 500 mg', 'description' => 'Antibiótico fluoroquinolona de amplio espectro.', 'price' => 18.00, 'stock' => 55, 'minimum_stock' => 10, 'expiration_date' => '2027-11-10', 'requires_prescription' => true, 'category' => 'Antibióticos', 'image' => $img('1584515933487-779824d29309')],
            ['sku' => 'ANT-004', 'name' => 'Penicilina V 250 mg', 'description' => 'Antibiótico betalactámico para infecciones leves.', 'price' => 12.00, 'stock' => 90, 'minimum_stock' => 20, 'expiration_date' => '2027-07-30', 'requires_prescription' => true, 'category' => 'Antibióticos', 'image' => $img('1576091160550-2173dba999ef')],
            // Vitaminas y suplementos
            ['sku' => 'VIT-001', 'name' => 'Vitamina C 1 g', 'description' => 'Suplemento alimenticio para fortalecer el sistema inmunológico.', 'price' => 9.00, 'stock' => 80, 'minimum_stock' => 15, 'expiration_date' => '2028-01-31', 'requires_prescription' => false, 'category' => 'Vitaminas y suplementos', 'image' => $img('1571781926291-c477ebfd024b')],
            ['sku' => 'VIT-002', 'name' => 'Vitamina D 1000 UI', 'description' => 'Vitamina D para la salud ósea y absorción de calcio.', 'price' => 22.00, 'stock' => 70, 'minimum_stock' => 12, 'expiration_date' => '2028-06-30', 'requires_prescription' => false, 'category' => 'Vitaminas y suplementos', 'image' => $img('1515377905703-c4788e51af15')],
            ['sku' => 'VIT-003', 'name' => 'Complejo B Forte', 'description' => 'Complejo vitamínico B para la energía y vitalidad.', 'price' => 16.00, 'stock' => 65, 'minimum_stock' => 14, 'expiration_date' => '2028-03-15', 'requires_prescription' => false, 'category' => 'Vitaminas y suplementos', 'image' => $img('1571781926291-c477ebfd024b')],
            ['sku' => 'VIT-004', 'name' => 'Calcio + Magnesio', 'description' => 'Suplemento mineral para huesos fuertes y músculos sanos.', 'price' => 25.00, 'stock' => 55, 'minimum_stock' => 12, 'expiration_date' => '2028-02-28', 'requires_prescription' => false, 'category' => 'Vitaminas y suplementos', 'image' => $img('1515377905703-c4788e51af15')],
            ['sku' => 'VIT-005', 'name' => 'Ácido fólico 1 mg', 'description' => 'Suplemento de vitamina B9 ideal para mujeres embarazadas.', 'price' => 8.00, 'stock' => 60, 'minimum_stock' => 10, 'expiration_date' => '2028-04-30', 'requires_prescription' => false, 'category' => 'Vitaminas y suplementos', 'image' => $img('1571781926291-c477ebfd024b')],
            ['sku' => 'VIT-006', 'name' => 'Sulfato ferroso 300 mg', 'description' => 'Suplemento de hierro para combatir la anemia.', 'price' => 12.00, 'stock' => 75, 'minimum_stock' => 12, 'expiration_date' => '2028-05-31', 'requires_prescription' => false, 'category' => 'Vitaminas y suplementos', 'image' => $img('1515377905703-c4788e51af15')],
            // Cardiovasculares
            ['sku' => 'CAR-001', 'name' => 'Losartán 50 mg', 'description' => 'Antihipertensivo del grupo de los antagonistas de angiotensina II.', 'price' => 28.00, 'stock' => 90, 'minimum_stock' => 15, 'expiration_date' => '2027-11-20', 'requires_prescription' => true, 'category' => 'Cardiovasculares', 'image' => $img('1584308666744-24d5c474f2ae')],
            ['sku' => 'CAR-002', 'name' => 'Amlodipino 5 mg', 'description' => 'Bloqueante de canales de calcio para la hipertensión.', 'price' => 26.00, 'stock' => 85, 'minimum_stock' => 15, 'expiration_date' => '2028-01-15', 'requires_prescription' => true, 'category' => 'Cardiovasculares', 'image' => $img('1607619056574-7b8d3ee536b2')],
            // Antidiabéticos
            ['sku' => 'DIA-001', 'name' => 'Metformina 850 mg', 'description' => 'Antidiabético oral de primera línea para diabetes tipo 2.', 'price' => 18.00, 'stock' => 95, 'minimum_stock' => 20, 'expiration_date' => '2027-09-30', 'requires_prescription' => true, 'category' => 'Antidiabéticos', 'image' => $img('1584515933487-779824d29309')],
            // Antiparasitarios
            ['sku' => 'PAR-001', 'name' => 'Ivermectina 6 mg', 'description' => 'Antiparasitario de amplio espectro para diversas parasitosis.', 'price' => 22.00, 'stock' => 50, 'minimum_stock' => 8, 'expiration_date' => '2027-12-10', 'requires_prescription' => false, 'category' => 'Antiparasitarios', 'image' => $img('1576091160550-2173dba999ef')],
            ['sku' => 'PAR-002', 'name' => 'Albendazol 400 mg', 'description' => 'Anthelmíntico de amplio espectro en dosis única.', 'price' => 6.50, 'stock' => 80, 'minimum_stock' => 10, 'expiration_date' => '2027-10-05', 'requires_prescription' => false, 'category' => 'Antiparasitarios', 'image' => $img('1607619056574-7b8d3ee536b2')],
            // Antigripales y respiratorios
            ['sku' => 'RES-001', 'name' => 'Salbutamol aerosol 100 mcg', 'description' => 'Broncodilatador de acción rápida para asma y EPOC.', 'price' => 20.00, 'stock' => 40, 'minimum_stock' => 8, 'expiration_date' => '2027-08-30', 'requires_prescription' => true, 'category' => 'Antigripales y respiratorios', 'image' => $img('1582719478250-c89cae4dc85b')],
            // Antihistamínicos
            ['sku' => 'HIS-001', 'name' => 'Cetirizina 10 mg', 'description' => 'Antihistamínico para rinitis alérgica y urticaria.', 'price' => 12.00, 'stock' => 70, 'minimum_stock' => 12, 'expiration_date' => '2027-11-12', 'requires_prescription' => false, 'category' => 'Antihistamínicos', 'image' => $img('1576091160550-2173dba999ef')],
            ['sku' => 'HIS-002', 'name' => 'Loratadina 10 mg', 'description' => 'Antihistamínico de uso diario para alergias.', 'price' => 13.50, 'stock' => 65, 'minimum_stock' => 10, 'expiration_date' => '2028-02-20', 'requires_prescription' => false, 'category' => 'Antihistamínicos', 'image' => $img('1584308666744-24d5c474f2ae')],
            ['sku' => 'HIS-003', 'name' => 'Clorfenamina 4 mg', 'description' => 'Antihistamínico clásico para procesos alérgicos.', 'price' => 15.00, 'stock' => 60, 'minimum_stock' => 10, 'expiration_date' => '2027-09-22', 'requires_prescription' => false, 'category' => 'Antihistamínicos', 'image' => $img('1607619056574-7b8d3ee536b2')],
            // Digestivos y antiácidos
            ['sku' => 'DIG-001', 'name' => 'Omeprazol 20 mg', 'description' => 'Inhibidor de la bomba de protones para la acidez y el reflujo.', 'price' => 24.00, 'stock' => 110, 'minimum_stock' => 15, 'expiration_date' => '2027-07-15', 'requires_prescription' => false, 'category' => 'Digestivos y antiácidos', 'image' => $img('1584515933487-779824d29309')],
            ['sku' => 'DIG-002', 'name' => 'Simeticona gotas 40 mg/ml', 'description' => 'Antiflatulento que alivia los gases y la distensión abdominal.', 'price' => 19.00, 'stock' => 45, 'minimum_stock' => 8, 'expiration_date' => '2027-11-25', 'requires_prescription' => false, 'category' => 'Digestivos y antiácidos', 'image' => $img('1582719478250-c89cae4dc85b')],
            ['sku' => 'DIG-003', 'name' => 'Metoclopramida 10 mg', 'description' => 'Antiemético para náuseas y vómitos.', 'price' => 17.00, 'stock' => 75, 'minimum_stock' => 12, 'expiration_date' => '2027-08-18', 'requires_prescription' => false, 'category' => 'Digestivos y antiácidos', 'image' => $img('1607619056574-7b8d3ee536b2')],
            // Antiinflamatorios
            ['sku' => 'INF-001', 'name' => 'Diclofenaco 50 mg', 'description' => 'Antiinflamatorio y analgésico para dolores musculares y articulares.', 'price' => 5.50, 'stock' => 95, 'minimum_stock' => 15, 'expiration_date' => '2027-10-28', 'requires_prescription' => false, 'category' => 'Antiinflamatorios', 'image' => $img('1584308666744-24d5c474f2ae')],
            ['sku' => 'INF-002', 'name' => 'Meloxicam 15 mg', 'description' => 'Antiinflamatorio de uso prolongado para artrosis y artritis.', 'price' => 14.00, 'stock' => 55, 'minimum_stock' => 10, 'expiration_date' => '2028-03-05', 'requires_prescription' => false, 'category' => 'Antiinflamatorios', 'image' => $img('1576091160550-2173dba999ef')],
            // Dermatológicos
            ['sku' => 'DER-001', 'name' => 'Miconazol crema 2%', 'description' => 'Antifúngico tópico para dermatitis y micosis de la piel.', 'price' => 16.50, 'stock' => 40, 'minimum_stock' => 8, 'expiration_date' => '2028-01-20', 'requires_prescription' => false, 'category' => 'Dermatológicos', 'image' => $img('1582719478250-c89cae4dc85b')],
            ['sku' => 'DER-002', 'name' => 'Clotrimazol crema 1%', 'description' => 'Antifúngico de uso tópico ampliamente utilizado.', 'price' => 9.00, 'stock' => 50, 'minimum_stock' => 10, 'expiration_date' => '2027-12-08', 'requires_prescription' => false, 'category' => 'Dermatológicos', 'image' => $img('1582719478250-c89cae4dc85b')],
            // Oftálmicos
            ['sku' => 'OFT-001', 'name' => 'Lágrimas artificiales 15 ml', 'description' => 'Solución oftálmica para el alivio del ojo seco.', 'price' => 21.00, 'stock' => 35, 'minimum_stock' => 6, 'expiration_date' => '2028-06-15', 'requires_prescription' => false, 'category' => 'Oftálmicos', 'image' => $img('1582719478250-c89cae4dc85b')],
            // Antitusivos y expectorantes
            ['sku' => 'TOX-001', 'name' => 'Ambroxol jarabe 15 mg/5 ml', 'description' => 'Mucolítico y expectorante para la tos con flemas.', 'price' => 15.50, 'stock' => 48, 'minimum_stock' => 8, 'expiration_date' => '2027-09-14', 'requires_prescription' => false, 'category' => 'Antitusivos y expectorantes', 'image' => $img('1582719478250-c89cae4dc85b')],
            // Relajantes musculares
            ['sku' => 'MUS-001', 'name' => 'Metocarbamol 750 mg', 'description' => 'Relajante muscular para contracturas y espasmos.', 'price' => 19.00, 'stock' => 65, 'minimum_stock' => 10, 'expiration_date' => '2027-10-12', 'requires_prescription' => false, 'category' => 'Relajantes musculares', 'image' => $img('1584308666744-24d5c474f2ae')],
            // Salud ósea y articular
            ['sku' => 'OSE-001', 'name' => 'Glucosamina + Condroitina', 'description' => 'Suplemento para la salud de las articulaciones y el cartílago.', 'price' => 45.00, 'stock' => 30, 'minimum_stock' => 6, 'expiration_date' => '2028-07-31', 'requires_prescription' => false, 'category' => 'Salud ósea y articular', 'image' => $img('1515377905703-c4788e51af15')],
        ];

        $medicineRows = array_map(fn ($m) => [
            'sku' => $m['sku'],
            'name' => $m['name'],
            'description' => $m['description'],
            'price' => $m['price'],
            'stock' => $m['stock'],
            'minimum_stock' => $m['minimum_stock'],
            'expiration_date' => $m['expiration_date'],
            'requires_prescription' => $m['requires_prescription'],
            'active' => true,
            'category_id' => $categoriesById[$m['category']],
            'image_url' => $m['image'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $medicines);

        DB::table('medicines')->upsert($medicineRows, ['sku'], ['name', 'description', 'price', 'stock', 'minimum_stock', 'expiration_date', 'requires_prescription', 'active', 'category_id', 'image_url', 'updated_at']);

        $medicinesById = DB::table('medicines')->get()->keyBy('sku');

        $clientes = [
            ['email' => 'cliente@farmacia.test', 'nombre' => 'Cliente mostrador', 'telefono' => '555-0100', 'documento' => '00000000'],
            ['email' => 'ana.mamani@example.com', 'nombre' => 'Ana Mamani', 'telefono' => '+591 700 111 22', 'documento' => '4773921'],
            ['email' => 'jorge.quispe@example.com', 'nombre' => 'Jorge Quispe', 'telefono' => '+591 711 223 34', 'documento' => '5482100'],
            ['email' => 'maria.fernandez@example.com', 'nombre' => 'María Fernández', 'telefono' => '+591 722 334 45', 'documento' => '6190837'],
            ['email' => 'luis.choque@example.com', 'nombre' => 'Luis Choque', 'telefono' => '+591 733 445 56', 'documento' => '7054012'],
            ['email' => 'carmen.vaca@example.com', 'nombre' => 'Carmen Vaca Díez', 'telefono' => '+591 744 556 67', 'documento' => '8126450'],
        ];

        foreach ($clientes as $cliente) {
            DB::table('clientes')->updateOrInsert(
                ['email' => $cliente['email']],
                ['nombre' => $cliente['nombre'], 'telefono' => $cliente['telefono'], 'documento' => $cliente['documento'], 'activo' => true, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $clienteId = DB::table('clientes')->where('email', 'cliente@farmacia.test')->value('id');

        $seedSales = [
            ['date' => $now, 'customer_name' => 'Cliente mostrador', 'payment_method' => 'cash', 'items' => [
                ['sku' => 'ANA-001', 'quantity' => 2],
                ['sku' => 'VIT-001', 'quantity' => 1],
            ]],
            ['date' => $now->copy()->subDay()->setTime(10, 30), 'customer_name' => 'Cliente mostrador', 'payment_method' => 'cash', 'items' => [
                ['sku' => 'ANA-002', 'quantity' => 2],
            ]],
            ['date' => $now->copy()->subDays(2)->setTime(15, 10), 'customer_name' => 'Cliente mostrador', 'payment_method' => 'card', 'items' => [
                ['sku' => 'ANT-002', 'quantity' => 1],
            ]],
            ['date' => $now->copy()->subDays(3)->setTime(9, 45), 'customer_name' => 'Cliente mostrador', 'payment_method' => 'transfer', 'items' => [
                ['sku' => 'VIT-001', 'quantity' => 3],
            ]],
        ];

        DB::table('inventory_movements')->truncate();
        DB::table('medicine_batches')->truncate();

        $soldBySku = [];
        foreach ($seedSales as $sale) {
            foreach ($sale['items'] as $item) {
                $soldBySku[$item['sku']] = ($soldBySku[$item['sku']] ?? 0) + $item['quantity'];
            }
        }

        // Lotes iniciales coherentes: cantidad = stock restante tras el demo (las ventas ya salieron del lote).
        foreach ($medicinesById as $sku => $medicine) {
            $sold = $soldBySku[$sku] ?? 0;
            $purchasePrice = round((float) $medicine->price * 0.6, 2);

            $batchId = DB::table('medicine_batches')->insertGetId([
                'medicine_id' => $medicine->id,
                'batch_number' => 'LOTE-'.$sku,
                'quantity' => $medicine->stock,
                'purchase_price' => $purchasePrice,
                'expiration_date' => $medicine->expiration_date,
                'supplier_name' => 'Distribuidora Vital',
                'received_at' => $now->copy()->subDays(60),
                'notes' => 'Lote inicial del sistema',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('inventory_movements')->insert([
                'medicine_id' => $medicine->id,
                'batch_id' => $batchId,
                'user_id' => $systemUser->id,
                'type' => 'entry',
                'quantity' => $medicine->stock + $sold,
                'unit_cost' => $purchasePrice,
                'reason' => 'recepcion',
                'notes' => 'Recepción inicial del lote '.$sku,
                'movement_date' => $now->copy()->subDays(60),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $saleNumber = 0;

        foreach ($seedSales as $sale) {
            $saleNumber++;

            $saleRef = 'V-'.str_pad((string) $saleNumber, 6, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $itemsData = [];

            foreach ($sale['items'] as $item) {
                $medicine = $medicinesById[$item['sku']];
                $lineTotal = $medicine->price * $item['quantity'];
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'medicine_id' => $medicine->id,
                    'batch_id' => DB::table('medicine_batches')->where('medicine_id', $medicine->id)->value('id'),
                    'quantity' => $item['quantity'],
                    'unit_price' => $medicine->price,
                    'line_total' => $lineTotal,
                ];
            }

            DB::table('sales')->updateOrInsert(
                ['sale_number' => $saleRef],
                [
                    'user_id' => $systemUser->id,
                    'customer_id' => $clienteId,
                    'customer_name' => $sale['customer_name'],
                    'payment_method' => $sale['payment_method'],
                    'status' => 'completed',
                    'subtotal' => $subtotal,
                    'tax' => 0,
                    'total' => $subtotal,
                    'created_at' => $sale['date'],
                    'updated_at' => $sale['date'],
                ]
            );

            $saleId = DB::table('sales')->where('sale_number', $saleRef)->value('id');

            foreach ($itemsData as $item) {
                DB::table('sale_items')->upsert([
                    [
                        'sale_id' => $saleId,
                        'medicine_id' => $item['medicine_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['line_total'],
                        'created_at' => $sale['date'],
                        'updated_at' => $sale['date'],
                    ],
                ], ['sale_id', 'medicine_id'], ['quantity', 'unit_price', 'subtotal', 'updated_at']);

                DB::table('inventory_movements')->insert([
                    'medicine_id' => $item['medicine_id'],
                    'batch_id' => $item['batch_id'],
                    'user_id' => $systemUser->id,
                    'type' => 'exit',
                    'quantity' => $item['quantity'],
                    'unit_cost' => 0,
                    'reason' => 'sale',
                    'notes' => 'Venta '.$saleRef,
                    'movement_date' => $sale['date'],
                    'created_at' => $sale['date'],
                    'updated_at' => $sale['date'],
                ]);
            }
        }

        $this->call(BlogSeeder::class);
    }
}
