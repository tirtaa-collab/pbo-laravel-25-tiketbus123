
@extends('layouts.app')

@section('title', 'Laporan Transaksi - 268 Trans')

@section('content')
<div class="container py-5">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Transaksi</h3>
            <p class="text-secondary mb-0">
                Rekap pemesanan dan pendapatan 268 Trans.
            </p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-primary mt-2">
            <i class="bi bi-printer"></i> Cetak Laporan
        </button>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.reports.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="start_date"
                               class="form-control"
                               value="{{ $startDate }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date"
                               class="form-control"
                               value="{{ $endDate }}">
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                    </div>

                    <div class="col-md-2 d-grid">
                        <a href="{{ route('admin.reports.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Total Pemesanan</div>
                    <h3 class="fw-bold mt-2">{{ $totalBookings }}</h3>
                    <i class="bi bi-ticket-perforated text-primary fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Booking Dikonfirmasi</div>
                    <h3 class="fw-bold text-success mt-2">
                        {{ $confirmedBookings }}
                    </h3>
                    <i class="bi bi-check-circle text-success fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Booking Pending</div>
                    <h3 class="fw-bold text-warning mt-2">
                        {{ $pendingBookings }}
                    </h3>
                    <i class="bi bi-clock-history text-warning fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Transaksi Lunas</div>
                    <h3 class="fw-bold text-success mt-2">
                        {{ $totalPaidTransactions }}
                    </h3>
                    <i class="bi bi-wallet2 text-success fs-3"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TOTAL PENDAPATAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="text-secondary">Total Pendapatan</div>
            <h2 class="fw-bold text-primary mt-2">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
            <small class="text-secondary">
                Dihitung dari transaksi dengan status pembayaran paid.
            </small>
        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Rincian Transaksi</h5>
                <span class="badge text-bg-success">Pembayaran Lunas</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Pembayaran</th>
                            <th>Pelanggan</th>
                            <th>Kode Booking</th>
                            <th>Rute</th>
                            <th>Metode</th>
                            <th>Tanggal Bayar</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payments->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $payment->payment_code }}</strong>
                                </td>

                                <td>
                                    {{ $payment->booking->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $payment->booking->booking_code ?? '-' }}
                                </td>

                                <td>
                                    @if($payment->booking && $payment->booking->schedule)
                                        {{ $payment->booking->schedule->route->originTerminal->city ?? '-' }}
                                        <i class="bi bi-arrow-right"></i>
                                        {{ $payment->booking->schedule->route->destinationTerminal->city ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if($payment->payment_method === 'qris')
                                        <span class="badge text-bg-primary">QRIS</span>
                                    @elseif($payment->payment_method === 'bank_transfer')
                                        <span class="badge text-bg-info">Bank Transfer</span>
                                    @elseif($payment->payment_method === 'e_wallet')
                                        <span class="badge text-bg-warning">E-Wallet</span>
                                    @else
                                        {{ ucfirst($payment->payment_method) }}
                                    @endif
                                </td>

                                <td>
                                    {{ $payment->paid_at
                                        ? $payment->paid_at->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="fw-bold text-primary">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge text-bg-success">Lunas</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-receipt fs-1 text-secondary"></i>
                                    <p class="text-secondary mt-2 mb-0">
                                        Belum ada transaksi pada periode ini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $payments->links() }}
            </div>

        </div>
    </div>

    <p class="text-secondary small mt-3">
        * Laporan ini menggunakan data pembayaran simulasi dari database 268 Trans.
    </p>

</div>
@endsection

@push('styles')
<style>
    @media print {
        nav, footer, form, button, .pagination {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        .container {
            max-width: 100% !important;
            width: 100% !important;
        }
    }
</style>
@endpush
