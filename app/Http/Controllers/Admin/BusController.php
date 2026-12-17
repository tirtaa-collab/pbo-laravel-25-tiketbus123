<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusController extends Controller
{
    public function index(Request $request)
    {
        $buses = Bus::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('bus_code', 'like', "%{$search}%")
                      ->orWhere('bus_name', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.buses.index', compact('buses'));
    }

    public function create()
    {
        return view('admin.buses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_code' => [
                'required', 'string', 'max:50',
                'unique:buses,bus_code'
            ],
            'bus_name' => ['required', 'string', 'max:255'],
            'plate_number' => [
                'required', 'string', 'max:20',
                'unique:buses,plate_number'
            ],
            'bus_type' => [
                'required',
                Rule::in(['executive', 'economy'])
            ],
            'capacity' => ['required', 'integer', 'min:1'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:100'],
            'status' => [
                'required',
                Rule::in(['active', 'inactive', 'maintenance'])
            ],
        ]);

        $validated['facilities'] = $validated['facilities'] ?? [];

        Bus::create($validated);

        return redirect()
            ->route('admin.buses.index')
            ->with('success', 'Data bus berhasil ditambahkan.');
    }

    public function edit(Bus $bus)
    {
        return view('admin.buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus)
    {
        $validated = $request->validate([
            'bus_code' => [
                'required', 'string', 'max:50',
                Rule::unique('buses', 'bus_code')->ignore($bus->id)
            ],
            'bus_name' => ['required', 'string', 'max:255'],
            'plate_number' => [
                'required', 'string', 'max:20',
                Rule::unique('buses', 'plate_number')->ignore($bus->id)
            ],
            'bus_type' => [
                'required',
                Rule::in(['executive', 'economy'])
            ],
            'capacity' => ['required', 'integer', 'min:1'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:100'],
            'status' => [
                'required',
                Rule::in(['active', 'inactive', 'maintenance'])
            ],
        ]);

        $validated['facilities'] = $validated['facilities'] ?? [];

        $bus->update($validated);

        return redirect()
            ->route('admin.buses.index')
            ->with('success', 'Data bus berhasil diperbarui.');
    }

    public function destroy(Bus $bus)
    {
        try {
            $bus->delete();

            return redirect()
                ->route('admin.buses.index')
                ->with('success', 'Data bus berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('admin.buses.index')
                ->with('error', 'Bus tidak bisa dihapus karena masih digunakan oleh jadwal atau data kursi.');
        }
    }
}
