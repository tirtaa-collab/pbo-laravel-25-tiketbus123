@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Jadwal Perjalanan</h3>
            <p class="text-muted">Kelola jadwal keberangkatan 268 Trans.</p>
        </div>

        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.schedules.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari kode jadwal, bus, atau rute..."
                value="{{ request('search') }}">

            <button class="btn btn-outline-primary">Cari</button>

            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Jadwal</th>
                        <th>Bus</th>
                        <th>Rute</th>
                        <th>Keberangkatan</th>
                        <th>Kedatangan</th>
                        <th>Harga Tiket</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)
                    <tr>
                        <td>{{ $schedules->firstItem() + $loop->index }}</td>

                        <td>{{ $schedule->schedule_code }}</td>

                        <td>
                            {{ $schedule->bus->bus_name ?? '-' }}
                            <br>
                            <small class="text-muted">
                                {{ $schedule->bus->bus_code ?? '' }}
                            </small>
                        </td>

                        <td>
                            {{ $schedule->route->originTerminal->terminal_name ?? '-' }}
                            <i class="bi bi-arrow-right"></i>
                            {{ $schedule->route->destinationTerminal->terminal_name ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            Rp {{ number_format((float) $schedule->ticket_price, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="badge
                                {{ $schedule->status === 'scheduled' ? 'bg-success' :
                                   ($schedule->status === 'cancelled' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            Belum ada data jadwal perjalanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $schedules->links() }}
    </div>

</div>
@endsection
