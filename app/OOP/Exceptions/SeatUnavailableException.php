<?php

namespace App\OOP\Exceptions;

use Exception;

final class SeatUnavailableException extends Exception
{
    public function __construct(
        string $seatNumber,
        string $message = 'Kursi tidak tersedia'
    ) {
        parent::__construct(
            "{$message}: {$seatNumber}"
        );
    }
}
