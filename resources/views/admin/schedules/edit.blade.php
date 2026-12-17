@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Edit Jadwal Perjalanan</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.schedules._form', [
                    'buttonText' => 'Perbarui Jadwal'
                ])

            </form>

        </div>
    </div>

</div>
@endsection
