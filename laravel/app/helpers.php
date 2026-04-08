<?php

if (!function_exists('t')) {
    function t(string $en, string $ar): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }
}
