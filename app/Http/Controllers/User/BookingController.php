<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\Seat;
use App\Services\SeatReservationService;
use App\OOP\Exceptions\SeatUnavailableException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class BookingController extends Controller
{
    // Daftar jadwal yang tersedia
    public function schedules()
    {
        $schedules = Schedule::with([
            'bus',
            'route.originTerminal',
            'route.destinationTerminal'
        ])
            ->where('status', 'scheduled')
            ->where('departure_time', '>=', now())
            ->orderBy('departure_time')
            ->paginate(10);

        return view('user.schedules.index', compact('schedules'));
    }

    // Form pemesanan
    public function create(Schedule $schedule)
    {
        if (
            $schedule->status !== 'scheduled' ||
            $schedule->departure_time < now()
        ) {
            abort(404, 'Jadwal tidak tersedia.');
        }

        $schedule->load([
            'bus',
            'route.originTerminal',
            'route.destinationTerminal'
        ]);

        $reservedSeatIds = BookingSeat::where(
            'schedule_id',
            $schedule->id
        )->pluck('seat_id');

        $seats = $schedule->bus->seats()
            ->where('status', 'active')
            ->whereNotIn('id', $reservedSeatIds)
            ->orderBy('seat_number')
            ->get();

        return view('user.bookings.create', [
    'schedule' => $schedule,
    'availableSeats' => $seats,
]);
    }

    // Simpan pemesanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'seat_id' => ['required', 'exists:seats,id'],
            'passenger_name' => ['required', 'string', 'max:255'],
        ]);

        $schedule = Schedule::with('bus')
            ->findOrFail($validated['schedule_id']);

        if (
            $schedule->status !== 'scheduled' ||
            $schedule->departure_time < now()
        ) {
            return back()->withErrors([
                'schedule_id' => 'Jadwal sudah tidak tersedia.'
            ])->withInput();
        }

        $seat = Seat::findOrFail($validated['seat_id']);

        try {
            $booking = DB::transaction(function () use ($validated, $seat, $schedule) {

                $booking = Booking::create([
                    'booking_code' => SeatReservationService::generateBookingCode(),
                    'user_id' => Auth::id(),
                    'schedule_id' => $schedule->id,
                    'booking_date' => now()->toDateString(),
                    'total_amount' => 0,
                    'status' => 'pending',
                ]);

                $reservation = new SeatReservationService(
                    $booking->id,
                    $validated['passenger_name']
                );

                $reservation->reserveSeat($seat->seat_number);

                return $booking;
            });

            return redirect()->route('user.bookings.index')
                ->with('success', 'Pemesanan tiket berhasil dibuat. Kode booking: ' . $booking->booking_code);

        } catch (SeatUnavailableException $e) {

            return back()->withErrors([
                'seat_id' => $e->getMessage()
            ])->withInput();

        } catch (QueryException $e) {

            return back()->withErrors([
                'seat_id' => 'Kursi sudah dipesan pengguna lain. Silakan pilih kursi berbeda.'
            ])->withInput();
        }
    }

    // Riwayat pemesanan pengguna
    public function index()
    {
        $bookings = Booking::with([
            'schedule.bus',
            'schedule.route.originTerminal',
            'schedule.route.destinationTerminal',
            'bookingSeats.seat',
            'payments'
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }
}
