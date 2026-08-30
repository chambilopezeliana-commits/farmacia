<?php

if (! function_exists('bs_price')) {
    /**
     * Formatea un monto en bolivianos: Bs 12,50.
     */
    function bs_price(float|int|string|null $amount): string
    {
        return 'Bs '.number_format((float) $amount, 2, ',', '.');
    }
}

if (! function_exists('usd_price')) {
    /**
     * Convierte un monto en bolivianos a dólares: $1.80.
     */
    function usd_price(float|int|string|null $amount): string
    {
        $rate = (float) config('site.usd_rate', 6.96);

        return '$'.number_format((float) $amount / $rate, 2, '.', ',');
    }
}

if (! function_exists('dbl_price')) {
    /**
     * Precio en bolivianos con su equivalente en dólares.
     */
    function dbl_price(float|int|string|null $amount, string $muted = 'text-xs font-normal text-slate-400'): string
    {
        return bs_price($amount).' <span class="'.$muted.'">('.usd_price($amount).')</span>';
    }
}
