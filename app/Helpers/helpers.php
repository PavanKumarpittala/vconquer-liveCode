<?php
if (!function_exists('indian_number_format')) {
    function indian_number_format($num, $decimals = 2)
    {
        // Handle null / empty / zero
        if ($num === null || $num === '' || (float)$num == 0) {
            return '0';
        }

        // Remove commas if value is already formatted
        $num = str_replace(',', '', $num);

        // Force numeric
        $num = (float) $num;

        // Ensure decimal places
        $num = number_format($num, $decimals, '.', '');

        // Split integer & decimal parts
        $exploded = explode('.', $num);
        $intPart = $exploded[0];
        $decimalPart = isset($exploded[1]) ? '.' . $exploded[1] : '';

        // Indian number format
        $lastThree = substr($intPart, -3);
        $remaining = substr($intPart, 0, -3);

        if ($remaining !== '') {
            $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
            $intPart = $remaining . ',' . $lastThree;
        }

        return $intPart . $decimalPart;
    }
}
