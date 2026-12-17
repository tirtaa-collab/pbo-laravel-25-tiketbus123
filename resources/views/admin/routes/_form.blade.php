<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Kode Rute</label>
        <input type="text" name="route_code"
            class="form-control @error('route_code') is-invalid @enderror"
            value="{{ old('route_code', $route->route_code ?? '') }}"
            placeholder="Contoh: RTE-BDL-JKT">
        @error('route_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Jarak (KM)</label>
        <input type="number" name="distance_km" min="1" step="0.1"
            class="form-control @error('distance_km') is-invalid @enderror"
            value="{{ old('distance_km', $route->distance_km ?? '') }}"
            placeholder="Contoh: 360">
        @error('distance_km')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Terminal Asal</label>
        <select name="origin_terminal_id"
            class="form-select @error('origin_terminal_id') is-invalid @enderror">
            <option value="">-- Pilih Terminal Asal --</option>
            @foreach($terminals as $terminal)
                <option value="{{ $terminal->id }}"
                    @selected(old('origin_terminal_id', $route->origin_terminal_id ?? '') == $terminal->id)>
                    {{ $terminal->terminal_name }} - {{ $terminal->city }}
                </option>
            @endforeach
        </select>
        @error('origin_terminal_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Terminal Tujuan</label>
        <select name="destination_terminal_id"
            class="form-select @error('destination_terminal_id') is-invalid @enderror">
            <option value="">-- Pilih Terminal Tujuan --</option>
            @foreach($terminals as $terminal)
                <option value="{{ $terminal->id }}"
                    @selected(old('destination_terminal_id', $route->destination_terminal_id ?? '') == $terminal->id)>
                    {{ $terminal->terminal_name }} - {{ $terminal->city }}
                </option>
            @endforeach
        </select>
        @error('destination_terminal_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Estimasi Durasi</label>
        <input type="text" name="estimated_duration"
            class="form-control @error('estimated_duration') is-invalid @enderror"
            value="{{ old('estimated_duration', $route->estimated_duration ?? '') }}"
            placeholder="Contoh: 8 jam">
        @error('estimated_duration')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

   
<div class="col-md-6">
    <label class="form-label">Harga Dasar (Rp)</label>
    <input type="number" name="base_price" min="0" step="1"
    class="form-control"
    value="{{ old('base_price', $route->base_price ?? '') }}"
    placeholder="Contoh: 250000">
    @error('base_price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <small class="text-muted">Masukkan angka tanpa titik pemisah ribuan.</small>
</div>


    <div class="col-md-6">
        <label class="form-label">Status Rute</label>
        <select name="status" class="form-select">
            <option value="active"
                @selected(old('status', $route->status ?? 'active') == 'active')>
                Aktif
            </option>
            <option value="inactive"
                @selected(old('status', $route->status ?? '') == 'inactive')>
                Nonaktif
            </option>
        </select>
        @error('status')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>
