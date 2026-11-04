<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi "Rp 1.250.000". */
    function rupiah(int|float|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('whatsapp_url')) {
    /** Tautan wa.me ke nomor Leather 177 dengan pesan opsional. */
    function whatsapp_url(?string $message = null): string
    {
        $url = 'https://wa.me/'.config('leather.whatsapp');

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }
}
