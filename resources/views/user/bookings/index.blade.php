
@extends('layouts.app')

@section('title', 'Riwayat Pemesanan - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Riwayat Pemesanan</h3>
            <p class="text-secondary mb-0">
                Daftar tiket yang pernah Anda pesan.
            </p>
        </div>

        <a href="{{ route('user.schedules.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Pesan Tiket
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($bookings->count() > 0)

        <div class="row g-4">
            @foreach($bookings as $booking)
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                                <div>
                                    <small class="text-secondary">Kode Booking</small>
                                    <h5 class="fw-bold text-primary mb-0">
                                        {{ $booking->booking_code }}
                                    </h5>
                                </div>

                                @php
                                    $statusClass = match($booking->status) {
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'cancelled' => 'danger',
                                        'completed' => 'primary',
                                        default => 'secondary',
                                    };
                                @endphp

                                <span class="badge text-bg-{{ $statusClass }} align-self-start">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <hr>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-secondary">Rute Perjalanan</small>

                                    <h5 class="fw-semibold">
                                        {{ $booking->schedule->route->originTerminal->city }}
                                        <i class="bi bi-arrow-right text-primary"></i>
                                        {{ $booking->schedule->route->destinationTerminal->city }}
                                    </h5>

                                    <p class="mb-1">
                                        <strong>Bus:</strong>
                                        {{ $booking->schedule->bus->bus_name }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Jadwal:</strong>
                                        {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i') }}
                                    </p>

                                    <p class="mb-0">
                                        <strong>Tanggal Booking:</strong>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-secondary">Informasi Penumpang</small>

                                    @forelse($booking->bookingSeats as $bookingSeat)
                                        <p class="mb-1">
                                            <strong>{{ $bookingSeat->passenger_name }}</strong>
                                            <span class="badge text-bg-light">
                                                Kursi {{ $bookingSeat->seat->seat_number }}
                                            </span>
                                        </p>
                                    @empty
                                        <p class="text-secondary">Belum ada kursi.</p>
                                    @endforelse

                                    <hr>

                                    <div class="d-flex justify-content-between">
                                        <strong>Total Pembayaran</strong>
                                        <strong class="text-primary">
                                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    @if($booking->status === 'pending')
                                        <a href="{{ route('user.payments.create', $booking->id) }}"
                                            class="btn btn-success btn-sm mt-3">
                                            <i class="bi bi-credit-card me-1"></i>
                                            Bayar Sekarang
                                        </a>

                                    @elseif($booking->status === 'confirmed')
                                        <span class="badge text-bg-success mt-3">
                                            <i class="bi bi-check-circle"></i>
                                            Pembayaran Lunas
                                        </span>
                                    @endif

                                    @if($booking->payments->isNotEmpty())
                                        <div class="mt-3 small text-secondary">
                                            <p class="mb-1">
                                                <strong>Metode Pembayaran:</strong>
                                                {{ ucfirst(str_replace('_', ' ', $booking->payments->first()->payment_method)) }}
                                            </p>

                                            <p class="mb-0">
                                                <strong>Status Pembayaran:</strong>
                                                {{ ucfirst($booking->payments->first()->payment_status) }}
                                            </p>
                                        </div>
                                    @endif

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $bookings->links() }}
        </div>

    @else
        <div class="card border-0 shadow-sm text-center p-5">
            <i class="bi bi-ticket-perforated display-3 text-secondary"></i>

            <h5 class="mt-3">Belum Ada Pemesanan</h5>

            <p class="text-secondary">
                Anda belum memiliki riwayat pemesanan tiket.
            </p>

            <a href="{{ route('user.schedules.index') }}"
                class="btn btn-primary mx-auto">
                Cari Jadwal Bus
            </a>
        </div>
    @endif

</div>
@endsection
