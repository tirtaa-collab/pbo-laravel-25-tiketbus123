@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Tambah Jadwal Perjalanan</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf

                @include('admin.schedules._form', [
                    'buttonText' => 'Simpan Jadwal'
                ])

            </form>

        </div>
    </div>

</div>
@endsection
