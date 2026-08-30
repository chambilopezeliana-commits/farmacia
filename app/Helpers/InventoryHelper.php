<?php

namespace App\Helpers;

class InventoryHelper
{
    public const ENTRY_REASONS = [
        'recepcion' => 'Recepción de mercancía',
        'compra' => 'Compra',
        'devolucion' => 'Devolución de producto',
        'ajuste' => 'Ajuste de inventario',
        'otro' => 'Otro',
    ];

    public const EXIT_REASONS = [
        'sale' => 'Venta',
        'cancelacion' => 'Anulación de venta',
        'merma' => 'Merma',
        'vencimiento' => 'Vencimiento',
        'deterioro' => 'Deterioro',
        'perdida' => 'Pérdida',
        'uso_interno' => 'Uso interno',
        'ajuste' => 'Ajuste de inventario',
        'otro' => 'Otro',
    ];

    public static function entryReasons(): array
    {
        return self::ENTRY_REASONS;
    }

    public static function exitReasons(): array
    {
        return self::EXIT_REASONS;
    }

    public static function reasonLabel(?string $reason): string
    {
        $reason = trim((string) $reason);

        if ($reason === '') {
            return '—';
        }

        return self::ENTRY_REASONS[$reason]
            ?? self::EXIT_REASONS[$reason]
            ?? ucfirst(str_replace('_', ' ', $reason));
    }
}
