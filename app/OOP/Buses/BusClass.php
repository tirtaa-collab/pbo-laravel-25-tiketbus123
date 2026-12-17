<?php

namespace App\OOP\Buses;

abstract class BusClass
{
    // Encapsulation: properti dilindungi menggunakan protected
    protected string $busCode;
    protected string $busName;
    protected int $capacity;
    protected float $basePrice;

    // Constructor
    public function __construct(
        string $busCode,
        string $busName,
        int $capacity,
        float $basePrice
    ) {
        $this->busCode = $busCode;
        $this->busName = $busName;
        $this->capacity = $capacity;
        $this->basePrice = $basePrice;
    }

    // Getter
    public function getBusCode(): string
    {
        return $this->busCode;
    }

    public function getBusName(): string
    {
        return $this->busName;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    // Abstract method: wajib diimplementasikan oleh class turunan
    abstract public function calculateTicketPrice(): float;

    // Method biasa
    public function getBusInformation(): string
    {
        return "Kode: {$this->busCode}, "
            . "Nama: {$this->busName}, "
            . "Kapasitas: {$this->capacity} kursi";
    }

    // Destructor
    public function __destruct()
    {
        // Pembersihan saat objek dihancurkan
    }
}
