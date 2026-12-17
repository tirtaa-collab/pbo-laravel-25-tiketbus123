{{-- KODE BUS --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Kode Bus</label>

    <input type="text"
           name="bus_code"
           class="form-control @error('bus_code') is-invalid @enderror"
           value="{{ old('bus_code', $bus->bus_code ?? '') }}"
           placeholder="Contoh: BUS-001">

    @error('bus_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- NAMA BUS --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Nama Bus</label>

    <input type="text"
           name="bus_name"
           class="form-control @error('bus_name') is-invalid @enderror"
           value="{{ old('bus_name', $bus->bus_name ?? '') }}"
           placeholder="Contoh: 268 Trans Executive">

    @error('bus_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- NOMOR POLISI --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Nomor Polisi</label>

    <input type="text"
           name="plate_number"
           class="form-control @error('plate_number') is-invalid @enderror"
           value="{{ old('plate_number', $bus->plate_number ?? '') }}"
           placeholder="Contoh: BE 1234 AB">

    @error('plate_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- TIPE BUS --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Tipe Bus</label>

    <select name="bus_type"
            class="form-select @error('bus_type') is-invalid @enderror">

        <option value="">-- Pilih Tipe Bus --</option>

        <option value="executive"
            @selected(old('bus_type', $bus->bus_type ?? '') === 'executive')>
            Executive
        </option>

        <option value="economy"
            @selected(old('bus_type', $bus->bus_type ?? '') === 'economy')>
            Economy
        </option>

    </select>

    @error('bus_type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- KAPASITAS --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Kapasitas Kursi</label>

    <input type="number"
           name="capacity"
           min="1"
           class="form-control @error('capacity') is-invalid @enderror"
           value="{{ old('capacity', $bus->capacity ?? '') }}"
           placeholder="Contoh: 30">

    @error('capacity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- FASILITAS --}}
@php
    $selectedFacilities = old(
        'facilities',
        $bus->facilities ?? []
    );

    if (!is_array($selectedFacilities)) {
        $selectedFacilities = [];
    }
@endphp

<div class="mb-3">
    <label class="form-label fw-semibold">Fasilitas Bus</label>

    <div class="row g-2">

        @foreach([
            'AC',
            'WiFi',
            'Reclining Seat',
            'Toilet',
            'USB Charger',
            'TV',
            'Selimut',
            'Bantal'
        ] as $facility)

            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="facilities[]"
                           value="{{ $facility }}"
                           id="facility_{{ $loop->index }}"
                           @checked(in_array($facility, $selectedFacilities))>

                    <label class="form-check-label"
                           for="facility_{{ $loop->index }}">
                        {{ $facility }}
                    </label>
                </div>
            </div>

        @endforeach

    </div>

    @error('facilities')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>


{{-- STATUS --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Status Bus</label>

    <select name="status"
            class="form-select @error('status') is-invalid @enderror">

        <option value="active"
            @selected(old('status', $bus->status ?? 'active') === 'active')>
            Aktif
        </option>

        <option value="inactive"
            @selected(old('status', $bus->status ?? 'active') === 'inactive')>
            Nonaktif
        </option>

        <option value="maintenance"
            @selected(old('status', $bus->status ?? 'active') === 'maintenance')>
            Maintenance
        </option>

    </select>

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


{{-- TOMBOL --}}
<button type="submit" class="btn btn-orange rounded-pill px-4">
    {{ $buttonText }}
</button>

<a href="{{ route('admin.buses.index') }}"
   class="btn btn-secondary rounded-pill px-4">
    Kembali
</a>
