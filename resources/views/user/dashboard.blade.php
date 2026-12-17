@extends('layouts.app')

@section('title', 'Dashboard User - 268 Trans')

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
        <h2 class="fw-bold">
            Halo, {{ auth()->user()->name }}!
        </h2>

        <p class="text-secondary">
            Selamat datang di Dashboard 268 Trans.
            Siap untuk perjalanan berikutnya?
        </p>

        <div class="mt-3">
            <a href="{{ route('home') }}#jadwal"
                class="btn btn-orange px-4">
                <i class="bi bi-search me-2"></i>
                Cari Tiket Bus
            </a>
        </div>
    </div>
</div>
@endsection
