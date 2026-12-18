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