@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Edit Rute Perjalanan</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.routes.update', $route->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.routes._form', ['buttonText' => 'Perbarui Rute'])
            </form>
        </div>
    </div>
</div>
@endsection
