
@extends('layouts.app')

@section('title', 'Data Pemesanan - 268 Trans')

@section('content')
<div class="container py-5">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Pemesanan Tiket</h3>
            <p class="text-secondary mb-0">
                Kelola dan pantau seluruh transaksi pelanggan 268 Trans.
            </p>
        </div>
        <span class="badge text-bg-primary fs-6 mt-2">
            Total: {{ $bookings->total() }} Booking
        </span>
    </div>

    {{-- NOTIFIKASI --}}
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

    {{-- PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.bookings.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari kode booking, nama pelanggan, atau email..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL BOOKING --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Perjalanan</th>
                            <th>Jadwal</th>
                            <th>Kursi</th>
                            <th>Total</th>
                            <th>Status Booking</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    {{ $bookings->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $booking->booking_code }}</strong>
                                    <div class="small text-secondary">
                                        {{ $booking->booking_date }}
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $booking->user->name ?? '-' }}</strong>
                                    <div class="small text-secondary">
                                        {{ $booking->user->email ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        {{ $booking->schedule->route->originTerminal->city ?? '-' }}
                                        <i class="bi bi-arrow-right"></i>
                                        {{ $booking->schedule->route->destinationTerminal->city ?? '-' }}
                                    </strong>
                                    <div class="small text-secondary">
                                        {{ $booking->schedule->bus->bus_name ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    @if($booking->schedule)
                                        {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d/m/Y') }}
                                        <div class="small text-secondary">
                                            {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @forelse($booking->bookingSeats as $item)
                                        <span class="badge text-bg-primary mb-1">
                                            {{ $item->seat->seat_number ?? '-' }}
                                        </span>
                                    @empty
                                        -
                                    @endforelse
                                </td>

                                <td class="fw-bold text-primary">
                                    Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($booking->status === 'confirmed')
                                        <span class="badge text-bg-success">Confirmed</span>
                                    @elseif($booking->status === 'pending')
                                        <span class="badge text-bg-warning">Pending</span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @forelse($booking->payments as $payment)
                                        @if($payment->payment_status === 'paid')
                                            <span class="badge text-bg-success">Lunas</span>
                                        @else
                                            <span class="badge text-bg-warning">
                                                {{ ucfirst($payment->payment_status) }}
                                            </span>
                                        @endif

                                        <div class="small text-secondary mt-1">
                                            {{ strtoupper($payment->payment_method) }}
                                        </div>
                                    @empty
                                        <span class="badge text-bg-secondary">
                                            Belum Dibayar
                                        </span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <p class="text-secondary mb-0 mt-2">
                                        Belum ada data pemesanan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $bookings->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
