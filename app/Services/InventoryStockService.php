<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryStockService
{
    public static function registerEntry(Medicine $medicine, array $data, ?User $user = null): MedicineBatch
    {
        if (($data['quantity'] ?? 0) <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'La cantidad de entrada debe ser mayor que cero.',
            ]);
        }

        return DB::transaction(function () use ($medicine, $data, $user) {
            $batchNumber = trim((string) ($data['batch_number'] ?? $data['lot_number'] ?? '')) ?: 'AUTO-'.now()->format('YmdHis');
            $quantity = (int) $data['quantity'];

            $batch = $medicine->batches()->firstOrCreate(
                ['batch_number' => $batchNumber],
                [
                    'quantity' => 0,
                    'purchase_price' => (float) ($data['purchase_price'] ?? 0),
                    'expiration_date' => $data['expiration_date'] ?? null,
                    'supplier_name' => $data['supplier_name'] ?? null,
                    'received_at' => $data['received_at'] ?? now(),
                    'notes' => $data['notes'] ?? null,
                ]
            );

            $batch->quantity += $quantity;
            $batch->purchase_price = (float) ($data['purchase_price'] ?? $batch->purchase_price ?? 0);
            $batch->expiration_date = $data['expiration_date'] ?? $batch->expiration_date;
            $batch->supplier_name = $data['supplier_name'] ?? $batch->supplier_name;
            $batch->received_at = $data['received_at'] ?? $batch->received_at ?? now();
            $batch->notes = $data['notes'] ?? $batch->notes;
            $batch->save();

            self::logMovement($medicine, $batch, 'entry', $quantity, $data['purchase_price'] ?? $batch->purchase_price, $user, $data['reason'] ?? 'recepcion', $data['notes'] ?? 'Recepción de inventario');
            self::syncMedicineStock($medicine);

            return $batch->fresh();
        });
    }

    public static function registerExit(Medicine $medicine, int $quantity, ?User $user = null, ?string $reason = 'sale', ?string $notes = null): int
    {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'La cantidad de salida debe ser mayor que cero.',
            ]);
        }

        return DB::transaction(function () use ($medicine, $quantity, $user, $reason, $notes) {
            $available = (int) $medicine->batches()->where('quantity', '>', 0)->sum('quantity');

            if ($available === 0 && $medicine->stock > 0) {
                $medicine->batches()->create([
                    'batch_number' => 'AUTO-'.now()->format('YmdHis'),
                    'quantity' => (int) $medicine->stock,
                    'expiration_date' => $medicine->expiration_date,
                    'received_at' => now(),
                    'notes' => 'Lote implícito desde el stock registrado',
                ]);
                $available = (int) $medicine->stock;
            }

            if ($available < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'No hay suficiente stock disponible para esta salida.',
                ]);
            }

            $remaining = $quantity;
            $batches = $medicine->batches()
                ->where('quantity', '>', 0)
                ->orderBy('expiration_date')
                ->oldest('expiration_date')
                ->get();

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                $deduct = min($batch->quantity, $remaining);
                $batch->quantity -= $deduct;
                $batch->save();

                self::logMovement($medicine, $batch, 'exit', $deduct, $batch->purchase_price, $user, $reason ?? 'sale', $notes ?? 'Salida por movimiento de inventario');
                $remaining -= $deduct;
            }

            if ($remaining > 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'No fue posible descontar el stock solicitado con la política FEFO.',
                ]);
            }

            self::syncMedicineStock($medicine);

            return $quantity;
        });
    }

    protected static function syncMedicineStock(Medicine $medicine): void
    {
        $medicine->stock = (int) $medicine->batches()->sum('quantity');
        $earliestBatch = $medicine->batches()
            ->whereNotNull('expiration_date')
            ->orderBy('expiration_date')
            ->first();

        $medicine->expiration_date = $earliestBatch?->expiration_date ?? $medicine->expiration_date;
        $medicine->save();
    }

    protected static function logMovement(Medicine $medicine, MedicineBatch $batch, string $type, int $quantity, ?float $unitCost, ?User $user, ?string $reason, ?string $notes): void
    {
        InventoryMovement::create([
            'medicine_id' => $medicine->id,
            'batch_id' => $batch->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $quantity,
            'unit_cost' => $unitCost ?? 0,
            'reason' => $reason ?? $type,
            'notes' => $notes,
            'movement_date' => now(),
        ]);
    }
}
