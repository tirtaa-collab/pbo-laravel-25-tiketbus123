@extends('layouts.app')

@section('title', 'Tambah Bus - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="card border-0 shadow-sm rounded-4 mx-auto"
         style="max-width: 750px">

        <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold mb-2">Tambah Armada Bus</h2>

            <p class="text-secondary mb-4">
                Masukkan informasi armada bus baru 268 Trans.
            </p>

            <form action="{{ route('admin.buses.store') }}"
                  method="POST">

                @csrf

                @include('admin.buses._form', [
                    'buttonText' => 'Simpan Bus'
                ])

            </form>

        </div>
    </div>
</div>
@endsection
