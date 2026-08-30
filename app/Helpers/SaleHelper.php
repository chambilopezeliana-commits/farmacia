<?php

namespace App\Helpers;

class SaleHelper
{
    /**
     * @var array<string, string>
     */
    public const PAYMENT_METHODS = [
        'cash' => 'Efectivo',
        'card' => 'Tarjeta',
        'transfer' => 'Transferencia',
        'credit' => 'Crédito',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        'completed' => 'Completada',
        'cancelled' => 'Anulada',
    ];

    public static function paymentLabel(string $method): string
    {
        return self::PAYMENT_METHODS[$method] ?? $method;
    }

    public static function statusLabel(string $status): string
    {
        return self::STATUSES[$status] ?? $status;
    }
}
