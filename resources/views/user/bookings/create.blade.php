
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-2">Pesan Tiket Bus</h3>
    <p class="text-muted">Lengkapi data pemesanan perjalanan Anda.</p>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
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

    <div class="card shadow-sm">
        <div class="card-body">
            <h5>{{ $schedule->route->originTerminal->city }}
                <i class="bi bi-arrow-right"></i>
                {{ $schedule->route->destinationTerminal->city }}
            </h5>

            <hr>

            <p><strong>Kode Jadwal:</strong> {{ $schedule->schedule_code }}</p>
            <p><strong>Bus:</strong> {{ $schedule->bus->bus_name }}</p>
            <p><strong>Keberangkatan:</strong>
                {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y H:i') }}
            </p>
            <p><strong>Harga Tiket:</strong>
                Rp {{ number_format($schedule->ticket_price, 0, ',', '.') }}
            </p>

            <form action="{{ route('user.bookings.store') }}" method="POST">
                @csrf

                <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                <div class="mb-3">
                    <label class="form-label">Pilih Kursi</label>
                    <select name="seat_id" class="form-select" required>
                        <option value="">-- Pilih Kursi --</option>
                        @foreach($availableSeats as $seat)
                            <option value="{{ $seat->id }}"
                                {{ old('seat_id') == $seat->id ? 'selected' : '' }}>
                                {{ $seat->seat_number }} - {{ ucfirst($seat->seat_type) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Penumpang</label>
                    <input type="text"
                        name="passenger_name"
                        class="form-control"
                        value="{{ old('passenger_name') }}"
                        placeholder="Masukkan nama penumpang"
                        required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-ticket-perforated"></i>
                    Konfirmasi Pemesanan
                </button>

                <a href="{{ route('user.schedules.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
