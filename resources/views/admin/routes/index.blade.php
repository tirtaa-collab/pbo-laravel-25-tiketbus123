@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Rute Perjalanan</h3>
            <p class="text-muted">Kelola rute perjalanan 268 Trans.</p>
        </div>
        <a href="{{ route('admin.routes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Rute
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.routes.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari kode atau terminal..."
                value="{{ request('search') }}">
            <button class="btn btn-outline-primary">Cari</button>
            <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Rute</th>
                        <th>Terminal Asal</th>
                        <th>Terminal Tujuan</th>
                        <th>Jarak</th>
                        <th>Durasi</th>
                        <th>Harga Dasar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $route)
                    <tr>
                        <td>{{ $routes->firstItem() + $loop->index }}</td>
                        <td>{{ $route->route_code }}</td>
                        <td>{{ $route->originTerminal->terminal_name }}</td>
                        <td>{{ $route->destinationTerminal->terminal_name }}</td>
                        <td>{{ $route->distance_km }} km</td>
                        <td>{{ $route->estimated_duration }}</td>
                        <td>Rp {{ number_format((float) $route->base_price, 0, ',', '.') }}</td>
                        <td>
                            @if($route->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.routes.edit', $route->id) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('admin.routes.destroy', $route->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus rute ini?')">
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
                            Belum ada data rute.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $routes->links() }}
    </div>
</div>
@endsection
