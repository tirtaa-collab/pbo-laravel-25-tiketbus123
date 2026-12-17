@extends('layouts.app')

@section('title', 'Data Bus - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Armada Bus</h2>
            <p class="text-secondary mb-0">
                Kelola seluruh armada bus 268 Trans.
            </p>
        </div>

        <a href="{{ route('admin.buses.create') }}"
           class="btn btn-orange rounded-pill px-4">
            + Tambah Bus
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

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            {{-- Pencarian Bus --}}
            <form method="GET"
                  action="{{ route('admin.buses.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-9">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode, nama, atau nomor polisi bus..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        Cari
                    </button>

                    <a href="{{ route('admin.buses.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Tabel Bus --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Bus</th>
                            <th>Nama Bus</th>
                            <th>Nomor Polisi</th>
                            <th>Tipe</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($buses as $bus)
                            <tr>
                                <td>
                                    {{ $buses->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $bus->bus_code }}
                                    </span>
                                </td>

                                <td>{{ $bus->bus_name }}</td>

                                <td>{{ $bus->plate_number }}</td>

                                <td>
                                    @if($bus->bus_type === 'executive')
                                        <span class="badge bg-primary">
                                            Executive
                                        </span>
                                    @else
                                        <span class="badge bg-info text-dark">
                                            Economy
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $bus->capacity }} Kursi</td>

                                <td>
                                    @if($bus->status === 'active')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @elseif($bus->status === 'maintenance')
                                        <span class="badge bg-warning text-dark">
                                            Maintenance
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.buses.edit', $bus) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.buses.destroy', $bus) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus bus ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center py-4 text-secondary">
                                    Belum ada data bus.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            {{ $buses->links() }}

        </div>
    </div>
</div>
@endsection
