@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Tambah Rute Perjalanan</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.routes.store') }}" method="POST">
                @csrf
                @include('admin.routes._form', ['buttonText' => 'Simpan Rute'])
            </form>
        </div>
    </div>
</div>
@endsection
