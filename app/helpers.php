<?php
if (!function_exists('isActive')) {
    function isActive($route): string
    {
        return request()->routeIs($route) ? 'active' : '';
    }
}
