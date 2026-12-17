<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Bus;
use App\Models\Route as BusRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with([
            'bus',
            'route.originTerminal',
            'route.destinationTerminal'
        ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('schedule_code', 'like', "%{$search}%")
                        ->orWhereHas('bus', function ($bus) use ($search) {
                            $bus->where('bus_name', 'like', "%{$search}%")
                                ->orWhere('bus_code', 'like', "%{$search}%");
                        })
                        ->orWhereHas('route', function ($route) use ($search) {
                            $route->where('route_code', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $buses = Bus::where('status', 'active')->get();
        $routes = BusRoute::where('status', 'active')->get();

        return view('admin.schedules.create', compact('buses', 'routes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_code' => ['required', 'string', 'max:50', 'unique:schedules,schedule_code'],
            'bus_id' => ['required', 'exists:buses,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'ticket_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal perjalanan berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $buses = Bus::where('status', 'active')->get();
        $routes = BusRoute::where('status', 'active')->get();

        return view('admin.schedules.edit', compact('schedule', 'buses', 'routes'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'schedule_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('schedules', 'schedule_code')->ignore($schedule->id),
            ],
            'bus_id' => ['required', 'exists:buses,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'ticket_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal perjalanan berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        try {
            $schedule->delete();

            return redirect()->route('admin.schedules.index')
                ->with('success', 'Jadwal perjalanan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak bisa dihapus karena masih digunakan oleh data pemesanan.');
        }
    }
}
