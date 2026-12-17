
@extends('layouts.app')

@section('title', 'Pembayaran - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Pembayaran Tiket</h3>
        <p class="text-secondary">
            Selesaikan pembayaran untuk mengonfirmasi tiket perjalanan Anda.
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Detail Perjalanan</h5>

                    <h4 class="fw-bold">
                        {{ $booking->schedule->route->originTerminal->city }}
                        <i class="bi bi-arrow-right text-primary"></i>
                        {{ $booking->schedule->route->destinationTerminal->city }}
                    </h4>

                    <hr>

                    <p>
                        <strong>Kode Booking:</strong>
                        {{ $booking->booking_code }}
                    </p>

                    <p>
                        <strong>Bus:</strong>
                        {{ $booking->schedule->bus->bus_name }}
                    </p>

                    <p>
                        <strong>Keberangkatan:</strong>
                        {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i') }}
                    </p>

                    <p class="mb-2"><strong>Penumpang dan Kursi:</strong></p>

                    @forelse($booking->bookingSeats as $item)
                        <div class="d-flex justify-content-between border rounded p-2 mb-2">
                            <span>{{ $item->passenger_name }}</span>
                            <span class="badge text-bg-primary">
                                Kursi {{ $item->seat->seat_number }}
                            </span>
                        </div>
                    @empty
                        <p class="text-secondary">Belum ada kursi dipesan.</p>
                    @endforelse

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Total Pembayaran</h5>
                        <h5 class="fw-bold text-primary mb-0">
                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                        </h5>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">Pilih Metode Pembayaran</h5>

                    <form action="{{ route('user.payments.store', $booking->id) }}"
                          method="POST">
                        @csrf

                        <label class="form-check border rounded p-3 mb-3">
                            <input
                                class="form-check-input me-2"
                                type="radio"
                                name="payment_method"
                                value="bank_transfer"
                                {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}
                                required
                            >
                            <i class="bi bi-bank me-2"></i>
                            Transfer Bank
                        </label>

                        <label class="form-check border rounded p-3 mb-3">
                            <input
                                class="form-check-input me-2"
                                type="radio"
                                name="payment_method"
                                value="e_wallet"
                                {{ old('payment_method') == 'e_wallet' ? 'checked' : '' }}
                            >
                            <i class="bi bi-wallet2 me-2"></i>
                            E-Wallet
                        </label>

                        <label class="form-check border rounded p-3 mb-4">
                            <input
                                class="form-check-input me-2"
                                type="radio"
                                name="payment_method"
                                value="qris"
                                {{ old('payment_method') == 'qris' ? 'checked' : '' }}
                            >
                            <i class="bi bi-qr-code me-2"></i>
                            QRIS
                        </label>

                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-1"></i>
                            Pembayaran ini merupakan simulasi untuk demonstrasi
                            aplikasi 268 Trans. Tidak ada transaksi uang sungguhan.
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            <i class="bi bi-check-circle me-1"></i>
                            Konfirmasi Pembayaran
                        </button>

                        <a href="{{ route('user.bookings.index') }}"
                           class="btn btn-outline-secondary w-100 mt-2">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
