<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $n): string
    {
        return 'Rp'.number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('jam_label')) {
    function jam_label(?string $jam): string
    {
        return $jam ? str_replace(':', '.', $jam) : '-';
    }
}
