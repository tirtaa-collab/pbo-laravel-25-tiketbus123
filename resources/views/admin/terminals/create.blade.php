@extends('layouts.app')

@section('title', 'Tambah Terminal - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="card border-0 shadow-sm rounded-4 mx-auto"
         style="max-width: 750px">

        <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold mb-2">Tambah Terminal</h2>

            <p class="text-secondary mb-4">
                Masukkan informasi terminal baru.
            </p>

            <form action="{{ route('admin.terminals.store') }}"
                  method="POST">

                @csrf

                @include('admin.terminals._form', [
                    'buttonText' => 'Simpan Terminal'
                ])

            </form>

        </div>
    </div>
</div>
@endsection
