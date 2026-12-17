@extends('layouts.app')

@section('title', 'Data Terminal - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Terminal</h2>
            <p class="text-secondary mb-0">Kelola terminal 268 Trans.</p>
        </div>
        <a href="{{ route('admin.terminals.create') }}"
           class="btn btn-orange rounded-pill px-4">
            + Tambah Terminal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('admin.terminals.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-9">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode, nama, atau kota terminal..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary w-100">Cari</button>
                    <a href="{{ route('admin.terminals.index') }}"
                       class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama Terminal</th>
                            <th>Kota</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($terminals as $terminal)
                            <tr>
                                <td>{{ $terminals->firstItem() + $loop->index }}</td>
                                <td>{{ $terminal->terminal_code }}</td>
                                <td>{{ $terminal->terminal_name }}</td>
                                <td>{{ $terminal->city }}</td>
                                <td>{{ $terminal->phone ?? '-' }}</td>
                                <td>
                                    @if($terminal->status === 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.terminals.edit', $terminal) }}"
                                           class="btn btn-sm btn-warning">Edit</a>

                                        <form action="{{ route('admin.terminals.destroy', $terminal) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus terminal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-4 text-secondary">
                                    Belum ada data terminal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $terminals->links() }}

        </div>
    </div>
</div>
@endsection
