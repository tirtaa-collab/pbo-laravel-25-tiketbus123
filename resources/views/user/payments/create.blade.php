
@extends('layouts.app')

@section('title', 'Pembayaran - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Pembayaran Tiket</h3>
        <p class="text-secondary">
            Selesaikan pembayaran perjalanan Anda.
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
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

                    <p class="fw-bold mb-2">Penumpang dan Kursi:</p>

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

                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold">Total Pembayaran</h5>
                        <h5 class="fw-bold text-primary">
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
                            <input class="form-check-input me-2"
                                   type="radio"
                                   name="payment_method"
                                   value="bank_transfer"
                                   required>
                            <i class="bi bi-bank me-2"></i>
                            Transfer Bank
                        </label>

                        <label class="form-check border rounded p-3 mb-3">
                            <input class="form-check-input me-2"
                                   type="radio"
                                   name="payment_method"
                                   value="e_wallet">
                            <i class="bi bi-wallet2 me-2"></i>
                            E-Wallet
                        </label>

                        <label class="form-check border rounded p-3 mb-3">
                            <input class="form-check-input me-2"
                                   type="radio"
                                   name="payment_method"
                                   value="qris">
                            <i class="bi bi-qr-code me-2"></i>
                            QRIS
                        </label>

                        {{-- QRIS SIMULASI --}}
                        <div id="qris-area"
                             class="border rounded p-3 text-center mb-3"
                             style="display: none;">

                            <h5 class="fw-bold">QRIS 268 TRANS</h5>

                            <p class="text-secondary small">
                                QR Code Simulasi Pembayaran
                            </p>

                            <div class="d-flex justify-content-center my-3">
                                <div id="qrcode"
                                     class="bg-white p-2 rounded"></div>
                            </div>

                            <h4 class="fw-bold text-primary">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </h4>

                            <p class="small mb-2">
                                Kode Booking:
                                <strong>{{ $booking->booking_code }}</strong>
                            </p>

                            <div class="alert alert-warning small mb-0">
                                <i class="bi bi-info-circle"></i>
                                Ini QR Code simulasi untuk demonstrasi aplikasi.
                                Tidak dapat digunakan untuk pembayaran sungguhan.
                            </div>
                        </div>

                        <div class="alert alert-info small">
                            Pembayaran 268 Trans merupakan simulasi.
                            Tidak ada uang sungguhan yang ditransaksikan.
                        </div>

                        <button type="submit"
                                class="btn btn-success w-100 py-2">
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

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll(
        'input[name="payment_method"]'
    );

    const qrisArea = document.getElementById('qris-area');
    const qrContainer = document.getElementById('qrcode');

    const qrText = @json(
        '268TRANS-SIMULASI|BOOKING=' . $booking->booking_code .
        '|AMOUNT=' . $booking->total_amount
    );

    let qrGenerated = false;

    function updatePaymentMethod() {
        const selected = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        if (selected && selected.value === 'qris') {
            qrisArea.style.display = 'block';

            if (!qrGenerated) {
                if (typeof QRCode === 'undefined') {
                    qrContainer.innerHTML =
                        '<p class="text-danger small">QR Code gagal dimuat. Periksa koneksi internet.</p>';
                    return;
                }

                new QRCode(qrContainer, {
                    text: qrText,
                    width: 200,
                    height: 200,
                    colorDark: '#000000',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });

                qrGenerated = true;
            }
        } else {
            qrisArea.style.display = 'none';
        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', updatePaymentMethod);
    });

    updatePaymentMethod();

});
</script>
@endpush
