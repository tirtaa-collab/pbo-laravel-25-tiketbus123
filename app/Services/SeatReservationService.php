<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\Seat;
use App\OOP\Contracts\SeatReservationInterface;
use App\OOP\Exceptions\SeatUnavailableException;
use App\OOP\Traits\GeneratesCode;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class SeatReservationService implements SeatReservationInterface
{
    use GeneratesCode;

    public function __construct(
        private int $bookingId,
        private string $passengerName
    ) {}

    public function reserveSeat(string $seatNumber): bool
    {
        try {
            return DB::transaction(function () use ($seatNumber) {

                $booking = Booking::query()
                    ->lockForUpdate()
                    ->findOrFail($this->bookingId);

                if ($booking->status !== 'pending') {
                    throw new \LogicException(
                        'Pemesanan ini tidak lagi menerima kursi.'
                    );
                }

                $schedule = Schedule::query()
                    ->lockForUpdate()
                    ->findOrFail($booking->schedule_id);

                $seat = Seat::query()
                    ->where('bus_id', $schedule->bus_id)
                    ->where('seat_number', $seatNumber)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$seat) {
                    throw new SeatUnavailableException(
                        $seatNumber,
                        'Kursi tidak tersedia pada bus ini'
                    );
                }

                $alreadyReserved = BookingSeat::query()
                    ->where('schedule_id', $schedule->id)
                    ->where('seat_id', $seat->id)
                    ->exists();

                if ($alreadyReserved) {
                    throw new SeatUnavailableException($seatNumber);
                }

                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'schedule_id' => $schedule->id,
                    'seat_id' => $seat->id,
                    'passenger_name' => $this->passengerName,
                    'price' => $schedule->ticket_price,
                ]);

                $booking->total_amount = BookingSeat::query()
                    ->where('booking_id', $booking->id)
                    ->sum('price');

                $booking->save();

                return true;
            });
        } catch (QueryException $exception) {
            // Menangani benturan pemesanan akibat request bersamaan.
            if ($exception->getCode() === '23000') {
                throw new SeatUnavailableException($seatNumber);
            }

            throw $exception;
        }
    }

    public function cancelReservation(string $seatNumber): bool
    {
        return DB::transaction(function () use ($seatNumber) {

            $booking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($this->bookingId);

            if ($booking->status !== 'pending') {
                throw new \LogicException(
                    'Pemesanan ini tidak dapat diubah.'
                );
            }

            $bookingSeat = BookingSeat::query()
                ->where('booking_id', $booking->id)
                ->whereHas('seat', function ($query) use ($seatNumber) {
                    $query->where('seat_number', $seatNumber);
                })
                ->first();

            if (!$bookingSeat) {
                return false;
            }

            $bookingSeat->delete();

            $booking->total_amount = BookingSeat::query()
                ->where('booking_id', $booking->id)
                ->sum('price');

            $booking->save();

            return true;
        });
    }

    public function getReservedSeats(): array
    {
        $booking = Booking::findOrFail($this->bookingId);

        return BookingSeat::query()
            ->with('seat:id,seat_number')
            ->where('schedule_id', $booking->schedule_id)
            ->get()
            ->pluck('seat.seat_number')
            ->filter()
            ->values()
            ->all();
    }

    public static function generateBookingCode(): string
    {
        return self::generateCode('BOOK');
    }
}
