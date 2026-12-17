<?php

namespace Tests\Unit;

use App\OOP\Buses\EconomyBus;
use App\OOP\Buses\ExecutiveBus;
use PHPUnit\Framework\TestCase;

class BusClassTest extends TestCase
{
    public function test_executive_bus_calculates_ticket_price(): void
    {
        $bus = new ExecutiveBus(
            'BUS-001',
            '268 Trans Executive',
            30,
            150000
        );

        $this->assertEquals(200000, $bus->calculateTicketPrice());
    }

    public function test_economy_bus_calculates_ticket_price(): void
    {
        $bus = new EconomyBus(
            'BUS-002',
            '268 Trans Economy',
            45,
            100000
        );

        $this->assertEquals(100000, $bus->calculateTicketPrice());
    }

    public function test_bus_information_contains_bus_details(): void
    {
        $bus = new ExecutiveBus(
            'BUS-003',
            '268 Trans Executive',
            30,
            150000
        );

        $information = $bus->getBusInformation();

        $this->assertStringContainsString('BUS-003', $information);
        $this->assertStringContainsString('268 Trans Executive', $information);
        $this->assertStringContainsString('30 kursi', $information);
        $this->assertStringContainsString('Executive', $information);
    }

    public function test_bus_properties_can_be_accessed_through_getters(): void
    {
        $bus = new EconomyBus(
            'BUS-004',
            '268 Trans Economy',
            45,
            100000
        );

        $this->assertSame('BUS-004', $bus->getBusCode());
        $this->assertSame('268 Trans Economy', $bus->getBusName());
        $this->assertSame(45, $bus->getCapacity());
        $this->assertSame(100000.0, $bus->getBasePrice());
    }
}
