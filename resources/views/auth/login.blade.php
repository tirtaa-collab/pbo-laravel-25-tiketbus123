@extends('layouts.app')

@section('title', 'Login - 268 Trans')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold">
                            <span style="color:#ff9f1c">268</span> TRANS
                        </h2>
                        <h4 class="fw-bold mt-3">Selamat Datang!</h4>
                        <p class="text-secondary">
                            Silakan login ke akun Anda.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>

                        <div class="form-check mb-4">
                            <input
                                type="checkbox"
                                name="remember"
                                class="form-check-input"
                                value="1"
                                id="remember"
                            >
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>

                        <button type="submit"
                            class="btn btn-orange w-100 py-2">
                            Login
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-secondary">
                            Belum punya akun?
                        </span>
                        <a href="{{ route('register') }}"
                            class="fw-bold text-decoration-none">
                            Daftar sekarang
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
