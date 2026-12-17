<?php

namespace Tests\Unit;

use App\OOP\Contracts\SeatReservationInterface;
use App\OOP\Exceptions\SeatUnavailableException;
use App\Services\SeatReservationService;
use PHPUnit\Framework\TestCase;

class SeatReservationOOPTest extends TestCase
{
    public function test_reservation_service_implements_interface(): void
    {
        $this->assertContains(
            SeatReservationInterface::class,
            class_implements(SeatReservationService::class)
        );
    }

    public function test_custom_exception_returns_correct_message(): void
    {
        $exception = new SeatUnavailableException('A1');

        $this->assertSame(
            'Kursi tidak tersedia: A1',
            $exception->getMessage()
        );
    }

    public function test_custom_exception_is_final(): void
    {
        $reflection = new \ReflectionClass(SeatUnavailableException::class);

        $this->assertTrue($reflection->isFinal());
    }

    public function test_booking_code_generator_returns_correct_format(): void
    {
        $code = SeatReservationService::generateBookingCode();

        $this->assertMatchesRegularExpression(
            '/^BOOK-[A-F0-9]{8}$/',
            $code
        );
    }
}
