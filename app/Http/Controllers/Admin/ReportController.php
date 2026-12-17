<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        // Filter berdasarkan tanggal booking
        $bookingQuery = Booking::query();

        if ($startDate) {
            $bookingQuery->whereDate('booking_date', '>=', $startDate);
        }

        if ($endDate) {
            $bookingQuery->whereDate('booking_date', '<=', $endDate);
        }

        $totalBookings = (clone $bookingQuery)->count();

        $confirmedBookings = (clone $bookingQuery)
            ->where('status', 'confirmed')
            ->count();

        $pendingBookings = (clone $bookingQuery)
            ->where('status', 'pending')
            ->count();

        // Filter pembayaran yang sudah lunas
        $paymentQuery = Payment::with([
            'booking.user',
            'booking.schedule.bus',
            'booking.schedule.route.originTerminal',
            'booking.schedule.route.destinationTerminal',
        ])->where('payment_status', 'paid');

        if ($startDate) {
            $paymentQuery->whereDate('paid_at', '>=', $startDate);
        }

        if ($endDate) {
            $paymentQuery->whereDate('paid_at', '<=', $endDate);
        }

        $totalPaidTransactions = (clone $paymentQuery)->count();

        $totalRevenue = (clone $paymentQuery)->sum('amount');

        $payments = (clone $paymentQuery)
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'totalPaidTransactions',
            'totalRevenue',
            'payments'
        ));
    }
}
