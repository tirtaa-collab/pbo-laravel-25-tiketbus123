<div class="mb-3">
    <label class="form-label fw-semibold">Kode Terminal</label>

    <input type="text"
           name="terminal_code"
           class="form-control @error('terminal_code') is-invalid @enderror"
           value="{{ old('terminal_code', $terminal->terminal_code ?? '') }}"
           placeholder="Contoh: TML-BDL">

    @error('terminal_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Nama Terminal</label>

    <input type="text"
           name="terminal_name"
           class="form-control @error('terminal_name') is-invalid @enderror"
           value="{{ old('terminal_name', $terminal->terminal_name ?? '') }}"
           placeholder="Nama terminal">

    @error('terminal_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Kota</label>

    <input type="text"
           name="city"
           class="form-control @error('city') is-invalid @enderror"
           value="{{ old('city', $terminal->city ?? '') }}"
           placeholder="Contoh: Bandar Lampung">

    @error('city')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Alamat</label>

    <textarea name="address"
              rows="3"
              class="form-control @error('address') is-invalid @enderror"
              placeholder="Alamat lengkap terminal">{{ old('address', $terminal->address ?? '') }}</textarea>

    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Nomor Telepon</label>

    <input type="text"
           name="phone"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $terminal->phone ?? '') }}"
           placeholder="Nomor telepon terminal">

    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label class="form-label fw-semibold">Status</label>

    <select name="status"
            class="form-select @error('status') is-invalid @enderror">

        <option value="active"
            @selected(old('status', $terminal->status ?? 'active') === 'active')>
            Aktif
        </option>

        <option value="inactive"
            @selected(old('status', $terminal->status ?? 'active') === 'inactive')>
            Nonaktif
        </option>
    </select>

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-orange rounded-pill px-4">
    {{ $buttonText }}
</button>

<a href="{{ route('admin.terminals.index') }}"
   class="btn btn-secondary rounded-pill px-4">
    Kembali
</a>
