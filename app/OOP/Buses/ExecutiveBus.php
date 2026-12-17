<?php

namespace App\OOP\Buses;

class ExecutiveBus extends BusClass
{
    public function calculateTicketPrice(): float
    {
        return $this->basePrice + 50000;
    }

    public function getBusInformation(): string
    {
        return parent::getBusInformation()
            . ", Jenis: Executive";
    }
}
