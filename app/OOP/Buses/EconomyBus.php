<?php

namespace App\OOP\Buses;

class EconomyBus extends BusClass
{
    public function calculateTicketPrice(): float
    {
        return $this->basePrice;
    }

    public function getBusInformation(): string
    {
        return parent::getBusInformation()
            . ", Jenis: Economy";
    }
}
