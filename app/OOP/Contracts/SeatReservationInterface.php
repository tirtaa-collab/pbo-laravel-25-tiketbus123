<?php

namespace App\OOP\Contracts;

interface SeatReservationInterface
{
    public function reserveSeat(string $seatNumber): bool;

    public function cancelReservation(string $seatNumber): bool;

    public function getReservedSeats(): array;
}
