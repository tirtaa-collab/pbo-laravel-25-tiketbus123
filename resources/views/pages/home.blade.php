
@extends('layouts.app')

@section('title', 'Beranda - 268 Trans')

@section('content')

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-warning mb-3 px-3 py-2">
                    Layanan Tiket Bus Online
                </span>

                <h1>Perjalanan Nyaman Dimulai Bersama 268 Trans.</h1>

                <p class="mt-3 mb-4">
                    Temukan jadwal perjalanan, pilih kursi favorit,
                    dan pesan tiket bus dengan mudah.
                </p>

                <a href="#jadwal" class="btn btn-orange btn-lg rounded-pill px-4">
                    Cari Tiket Sekarang
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="container" id="jadwal">
    <div class="search-card">
        <h4 class="fw-bold mb-4">Mau pergi ke mana hari ini?</h4>

        <form action="{{ route('user.schedules.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                {{-- KOTA ASAL --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kota Asal</label>

                    <select class="form-select" name="origin" id="origin" required>
                        <option value="">Pilih kota asal</option>

                        @foreach ($cities as $city)
                            <option value="{{ $city }}"
                                {{ request('origin') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KOTA TUJUAN --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kota Tujuan</label>

                    <select class="form-select" name="destination" id="destination" required>
                        <option value="">Pilih kota tujuan</option>

                        @foreach ($cities as $city)
                            <option value="{{ $city }}"
                                {{ request('destination') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TANGGAL --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Tanggal</label>

                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        min="{{ date('Y-m-d') }}"
                        value="{{ request('date') }}"
                        required
                    >
                </div>

                {{-- TOMBOL CARI --}}
                <div class="col-md-2">
                    <button type="submit" class="btn btn-orange w-100 py-2">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>

            </div>
        </form>

        <small class="text-secondary d-block mt-3">
            Pilih kota asal, tujuan, dan tanggal perjalanan untuk menemukan jadwal bus.
        </small>
    </div>
</section>

<section class="container py-5" id="tentang">
    <div class="text-center mb-5">
        <h2 class="section-title">Kenapa Memilih 268 Trans?</h2>
        <p class="text-secondary">
            Kami memberikan pengalaman perjalanan yang lebih mudah dan nyaman.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card feature-card p-4 h-100">
                <div class="feature-icon mb-3">
                    <i class="bi bi-bus-front"></i>
                </div>
                <h5 class="fw-bold">Armada Nyaman</h5>
                <p class="text-secondary mb-0">
                    Pilihan armada bus dengan fasilitas yang mendukung perjalanan.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card p-4 h-100">
                <div class="feature-icon mb-3">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
                <h5 class="fw-bold">Pesan dengan Mudah</h5>
                <p class="text-secondary mb-0">
                    Pilih jadwal dan kursi tanpa harus datang langsung ke terminal.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card p-4 h-100">
                <div class="feature-icon mb-3">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h5 class="fw-bold">Pemesanan Teratur</h5>
                <p class="text-secondary mb-0">
                    Informasi pemesanan dan perjalanan tersimpan dalam sistem.
                </p>
            </div>
        </div>

    </div>
</section>

{{-- MENCEGAH KOTA ASAL DAN TUJUAN SAMA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const origin = document.getElementById('origin');
    const destination = document.getElementById('destination');

    function updateDestinationOptions() {
        const selectedOrigin = origin.value;

        Array.from(destination.options).forEach(option => {
            if (option.value === '') {
                return;
            }

            option.disabled = option.value === selectedOrigin;
        });

        if (destination.value === selectedOrigin) {
            destination.value = '';
        }
    }

    origin.addEventListener('change', updateDestinationOptions);

    updateDestinationOptions();
});
</script>

@endsection
