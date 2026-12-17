<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // Halaman pembayaran
    public function create($bookingId)
    {
        $booking = Booking::with([
            'schedule.bus',
            'schedule.route.originTerminal',
            'schedule.route.destinationTerminal',
            'bookingSeats.seat',
            'payments',
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($bookingId);

        if ($booking->status !== 'pending') {
            return redirect()->route('user.bookings.index')
                ->with('error', 'Booking ini tidak dapat dibayar lagi.');
        }

        if ($booking->payments->contains('payment_status', 'paid')) {
            return redirect()->route('user.bookings.index')
                ->with('error', 'Pembayaran booking ini sudah lunas.');
        }

        return view('user.payments.create', compact('booking'));
    }

    // Proses simulasi pembayaran
    public function store(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:bank_transfer,e_wallet,qris',
            ],
        ]);

        try {
            DB::transaction(function () use ($validated, $bookingId) {

                $booking = Booking::where('user_id', Auth::id())
                    ->whereKey($bookingId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($booking->status !== 'pending') {
                    throw new \Exception('Booking tidak dapat dibayar.');
                }

                $payment = Payment::where('booking_id', $booking->id)
                    ->lockForUpdate()
                    ->first();

                if ($payment && $payment->payment_status === 'paid') {
                    throw new \Exception('Pembayaran sudah dilakukan.');
                }

                $paymentData = [
                    'payment_code' => $payment?->payment_code
                        ?? 'PAY-' . strtoupper(Str::random(10)),
                    'payment_method' => $validated['payment_method'],
                    'amount' => $booking->total_amount,
                    'payment_status' => 'paid',
                    'reference_number' => 'REF-' . strtoupper(Str::random(12)),
                    'paid_at' => now(),
                ];

                if ($payment) {
                    $payment->update($paymentData);
                } else {
                    $booking->payments()->create($paymentData);
                }

                $booking->update([
                    'status' => 'confirmed',
                ]);
            });

            return redirect()->route('user.bookings.index')
                ->with('success', 'Pembayaran berhasil! Tiket Anda sudah dikonfirmasi.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}