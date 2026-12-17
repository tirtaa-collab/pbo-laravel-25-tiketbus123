@extends('layouts.app')

@section('title', 'Registrasi - 268 Trans')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold">
                            <span style="color:#ff9f1c">268</span> TRANS
                        </h2>
                        <h4 class="fw-bold mt-3">Buat Akun Baru</h4>
                        <p class="text-secondary">
                            Daftar untuk mulai memesan tiket bus.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password
                            </label>
                            <input type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password" required>
                        </div>

                        <button type="submit" class="btn btn-orange w-100 py-2">
                            Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-secondary">Sudah punya akun?</span>
                        <a href="{{ route('login') }}"
                            class="fw-bold text-decoration-none">
                            Login
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
