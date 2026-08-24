<?php

namespace App\Core;

class Debug
{
    public static function dump($data): void
    {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }
    public static function dd($data): void
    {
        self::dump($data);
        die();
    }
}