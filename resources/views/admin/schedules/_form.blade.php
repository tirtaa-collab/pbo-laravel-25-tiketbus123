
@php
    $departureValue = old(
        'departure_time',
        isset($schedule) && $schedule->departure_time
            ? \Carbon\Carbon::parse($schedule->departure_time)->format('Y-m-d\TH:i')
            : ''
    );

    $arrivalValue = old(
        'arrival_time',
        isset($schedule) && $schedule->arrival_time
            ? \Carbon\Carbon::parse($schedule->arrival_time)->format('Y-m-d\TH:i')
            : ''
    );
@endphp

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Kode Jadwal</label>

        <input type="text" name="schedule_code"
            class="form-control @error('schedule_code') is-invalid @enderror"
            value="{{ old('schedule_code', $schedule->schedule_code ?? '') }}"
            placeholder="Contoh: SCH-BDL-JKT-001">

        @error('schedule_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Pilih Bus</label>

        <select name="bus_id"
            class="form-select @error('bus_id') is-invalid @enderror">

            <option value="">-- Pilih Bus --</option>

            @foreach($buses as $bus)
                <option value="{{ $bus->id }}"
                    @selected(old('bus_id', $schedule->bus_id ?? '') == $bus->id)>
                    {{ $bus->bus_code }} - {{ $bus->bus_name }}
                    ({{ $bus->capacity }} Kursi)
                </option>
            @endforeach

        </select>

        @error('bus_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Pilih Rute</label>

        <select name="route_id"
            class="form-select @error('route_id') is-invalid @enderror">

            <option value="">-- Pilih Rute --</option>

            @foreach($routes as $route)
                <option value="{{ $route->id }}"
                    @selected(old('route_id', $schedule->route_id ?? '') == $route->id)>
                    {{ $route->route_code }} -
                    {{ $route->originTerminal->terminal_name }}
                    ke
                    {{ $route->destinationTerminal->terminal_name }}
                </option>
            @endforeach

        </select>

        @error('route_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Harga Tiket (Rp)</label>

        <input type="number" name="ticket_price"
            min="0" step="1"
            class="form-control @error('ticket_price') is-invalid @enderror"
            value="{{ old('ticket_price', $schedule->ticket_price ?? '') }}"
            placeholder="Contoh: 250000">

        @error('ticket_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <small class="text-muted">Masukkan angka tanpa titik.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label">Waktu Keberangkatan</label>

        <input type="datetime-local" name="departure_time"
            class="form-control @error('departure_time') is-invalid @enderror"
            value="{{ $departureValue }}">

        @error('departure_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Waktu Kedatangan</label>

        <input type="datetime-local" name="arrival_time"
            class="form-control @error('arrival_time') is-invalid @enderror"
            value="{{ $arrivalValue }}">

        @error('arrival_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status Jadwal</label>

        <select name="status" class="form-select @error('status') is-invalid @enderror">

            <option value="scheduled"
                @selected(old('status', $schedule->status ?? 'scheduled') == 'scheduled')>
                Scheduled (Terjadwal)
            </option>

            <option value="cancelled"
                @selected(old('status', $schedule->status ?? '') == 'cancelled')>
                Cancelled (Dibatalkan)
            </option>

            <option value="completed"
                @selected(old('status', $schedule->status ?? '') == 'completed')>
                Completed (Selesai)
            </option>

        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label class="form-label">Catatan (Opsional)</label>

        <textarea name="notes" rows="3"
            class="form-control @error('notes') is-invalid @enderror"
            placeholder="Tambahkan catatan jadwal jika diperlukan">{{ old('notes', $schedule->notes ?? '') }}</textarea>

        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="mt-4 d-flex gap-2">

    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>

    <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>
