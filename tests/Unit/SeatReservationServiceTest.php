<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Bus;
use App\Models\Seat;
use App\Models\Route as BusRoute;
use App\Models\Terminal;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Services\SeatReservationService;
use App\OOP\Exceptions\SeatUnavailableException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class SeatReservationServiceTest extends TestCase
{
    use RefreshDatabase;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::create([
            'name' => 'User Testing',
            'email' => 'testing@268trans.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $origin = Terminal::create([
            'terminal_code' => 'TML-TEST-1',
            'terminal_name' => 'Terminal Lampung',
            'city' => 'Bandar Lampung',
            'address' => 'Jl. Test Lampung',
            'status' => 'active',
        ]);

        $destination = Terminal::create([
            'terminal_code' => 'TML-TEST-2',
            'terminal_name' => 'Terminal Jakarta',
            'city' => 'Jakarta',
            'address' => 'Jl. Test Jakarta',
            'status' => 'active',
        ]);

        $bus = Bus::create([
            'bus_code' => 'BUS-TEST-001',
            'bus_name' => 'Bus Testing',
            'plate_number' => 'BE 1234 TEST',
            'bus_type' => 'executive',
            'capacity' => 30,
            'facilities' => ['AC', 'WiFi'],
            'status' => 'active',
        ]);

        $seat = Seat::create([
            'bus_id' => $bus->id,
            'seat_number' => 'A1',
            'seat_type' => 'regular',
            'status' => 'active',
        ]);

        $route = BusRoute::create([
            'route_code' => 'RTE-TEST-001',
            'origin_terminal_id' => $origin->id,
            'destination_terminal_id' => $destination->id,
            'distance_km' => 360,
            'estimated_duration' => '8 jam',
            'base_price' => 200000,
            'status' => 'active',
        ]);

        $schedule = Schedule::create([
            'schedule_code' => 'SCH-TEST-001',
            'bus_id' => $bus->id,
            'route_id' => $route->id,
            'departure_time' => now()->addDays(2),
            'arrival_time' => now()->addDays(2)->addHours(8),
            'ticket_price' => 200000,
            'status' => 'scheduled',
        ]);

        $this->booking = Booking::create([
            'booking_code' => 'BOOK-TEST-001',
            'user_id' => $user->id,
            'schedule_id' => $schedule->id,
            'booking_date' => now()->toDateString(),
            'total_amount' => 0,
            'status' => 'pending',
        ]);
    }

    public function test_user_can_reserve_available_seat(): void
    {
        $service = new SeatReservationService(
            $this->booking->id,
            'Penumpang Testing'
        );

        $result = $service->reserveSeat('A1');

        $this->assertTrue($result);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $this->booking->id,
            'passenger_name' => 'Penumpang Testing',
        ]);

        $this->assertEquals(
            200000,
            (float) $this->booking->fresh()->total_amount
        );
    }

    public function test_same_seat_cannot_be_reserved_twice(): void
    {
        $service = new SeatReservationService(
            $this->booking->id,
            'Penumpang Testing'
        );

        $service->reserveSeat('A1');

        $this->expectException(SeatUnavailableException::class);

        $service->reserveSeat('A1');
    }

    public function test_user_can_cancel_reserved_seat(): void
    {
        $service = new SeatReservationService(
            $this->booking->id,
            'Penumpang Testing'
        );

        $service->reserveSeat('A1');

        $result = $service->cancelReservation('A1');

        $this->assertTrue($result);

        $this->assertDatabaseMissing('booking_seats', [
            'booking_id' => $this->booking->id,
        ]);

        $this->assertEquals(
            0,
            (float) $this->booking->fresh()->total_amount
        );
    }

    public function test_service_returns_reserved_seat_numbers(): void
    {
        $service = new SeatReservationService(
            $this->booking->id,
            'Penumpang Testing'
        );

        $service->reserveSeat('A1');

        $this->assertSame(
            ['A1'],
            $service->getReservedSeats()
        );
    }
}
