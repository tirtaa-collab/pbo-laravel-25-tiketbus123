
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-2">Cari Tiket Bus</h3>
    <p class="text-muted">Pilih jadwal perjalanan yang tersedia.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-3">

        @forelse($schedules as $schedule)

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <strong>{{ $schedule->schedule_code }}</strong>
                            <span class="badge bg-success">Tersedia</span>
                        </div>

                        <h5>
                            {{ $schedule->route->originTerminal->city }}
                            <i class="bi bi-arrow-right"></i>
                            {{ $schedule->route->destinationTerminal->city }}
                        </h5>

                        <p class="mb-1">
                            <i class="bi bi-bus-front"></i>
                            {{ $schedule->bus->bus_name }}
                        </p>

                        <p class="mb-1">
                            <i class="bi bi-calendar"></i>
                            {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y H:i') }}
                        </p>

                        <p class="mb-3">
                            <i class="bi bi-clock"></i>
                            Tiba:
                            {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('d M Y H:i') }}
                        </p>

                        <h5 class="text-primary mb-3">
                            Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}
                        </h5>

                        <a href="{{ route('user.bookings.create', $schedule->id) }}"
                           class="btn btn-primary w-100">
                            <i class="bi bi-ticket-perforated"></i>
                            Pesan Tiket
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada jadwal perjalanan yang tersedia.
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $schedules->links() }}
    </div>

</div>
@endsection
