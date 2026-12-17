@extends('layouts.app')

@section('title', 'Edit Terminal - 268 Trans')

@section('content')
<div class="container py-5">

    <div class="card border-0 shadow-sm rounded-4 mx-auto"
         style="max-width: 750px">

        <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold mb-2">Edit Terminal</h2>

            <p class="text-secondary mb-4">
                Perbarui informasi terminal.
            </p>

            <form action="{{ route('admin.terminals.update', $terminal) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('admin.terminals._form', [
                    'buttonText' => 'Simpan Perubahan'
                ])

            </form>

        </div>
    </div>
</div>
@endsection
