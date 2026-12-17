<?php

namespace App\OOP\Traits;

trait GeneratesCode
{
    public static function generateCode(string $prefix): string
    {
        return $prefix . '-' . strtoupper(
            bin2hex(random_bytes(4))
        );
    }
}
