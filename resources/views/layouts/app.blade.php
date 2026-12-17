<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '268 Trans - Tiket Bus Online')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #17243a;
        }

        .navbar {
            background: #102746;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 1px;
            color: #fff !important;
        }

        .brand-number {
            color: #ff9f1c;
        }

        .nav-link {
            color: #e8eef7 !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #ffb347 !important;
        }

        .btn-orange {
            background: #ff9f1c;
            color: #102746;
            border: none;
            font-weight: 700;
        }

        .btn-orange:hover {
            background: #f28c00;
            color: #102746;
        }

        .hero {
            background: linear-gradient(120deg, #102746, #174b78);
            color: white;
            padding: 90px 0 110px;
        }

        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.7rem);
            font-weight: 800;
        }

        .hero p {
            color: #d7e4f3;
            font-size: 1.1rem;
        }

        .search-card {
            background: white;
            color: #17243a;
            border-radius: 18px;
            padding: 28px;
            margin-top: -55px;
            position: relative;
            box-shadow: 0 12px 35px rgba(16, 39, 70, .12);
        }

        .form-control, .form-select {
            min-height: 48px;
        }

        .section-title {
            font-weight: 800;
            color: #102746;
        }

        .feature-card {
            border: 0;
            border-radius: 16px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(16, 39, 70, .06);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #fff1dc;
            color: #e98a00;
            font-size: 1.5rem;
        }

        footer {
            background: #102746;
            color: #d7e4f3;
        }
    </style>

    @stack('styles')
</head>
<body>

    
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #102746;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            268 TRANS
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                Dashboard Admin
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.bookings.index') }}">
                                Data Pemesanan
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.schedules.index') }}">
                                Cari Tiket
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.bookings.index') }}">
                                Riwayat Pemesanan
                            </a>
                        </li>
                    @endif

                    <li class="nav-item ms-lg-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning fw-bold">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-warning fw-bold"
                            href="{{ route('register') }}">
                            Daftar
                        </a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <h5 class="fw-bold text-white">
                <span class="brand-number">268</span> TRANS
            </h5>
            <p class="mb-1">Perjalanan nyaman, aman, dan terpercaya.</p>
            <small>&copy; {{ date('Y') }} 268 Trans. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
