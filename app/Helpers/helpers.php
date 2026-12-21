<?php

if (! function_exists('is_active')) {
    function is_active($route) {
        return Route::currentRouteName() == $route ? 'active' : '';
    }
}

if (! function_exists('is_parent_active')) {
    function is_parent_active($routes) {
        $currentRoute = Route::currentRouteName();
        foreach ($routes as $route) {
            if (str_starts_with($currentRoute, $route)) {
                return 'active';
            }
        }
        return '';
    }
}

if (! function_exists('formatNilai')) {
    function formatNilai($val): string {
        $num = round((float) $val, 2);
        if ($num == (int) $num) {
            return (string) (int) $num;
        }
        return rtrim(rtrim(number_format($num, 2, ',', ''), '0'), ',');
    }
}

if (! function_exists('formatTanggalId')) {
    function formatTanggalId($date): string {
        if (empty($date)) {
            return '-';
        }
        $ts = $date instanceof \DateTimeInterface ? $date->getTimestamp() : strtotime((string) $date);
        if (! $ts) {
            return (string) $date;
        }
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}