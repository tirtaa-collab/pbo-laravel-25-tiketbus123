<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\Terminal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteController extends Controller
{
    public function index(Request $request)
    {
        $routes = Route::with(['originTerminal', 'destinationTerminal'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('route_code', 'like', "%{$search}%")
                        ->orWhereHas('originTerminal', function ($t) use ($search) {
                            $t->where('terminal_name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('destinationTerminal', function ($t) use ($search) {
                            $t->where('terminal_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        $terminals = Terminal::where('status', 'active')->get();

        return view('admin.routes.create', compact('terminals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_code' => ['required', 'string', 'max:50', 'unique:routes,route_code'],
            'origin_terminal_id' => ['required', 'exists:terminals,id', 'different:destination_terminal_id'],
            'destination_terminal_id' => ['required', 'exists:terminals,id'],
            'distance_km' => ['required', 'numeric', 'min:1'],
            'estimated_duration' => ['required', 'string', 'max:100'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Route::create($validated);

        return redirect()->route('admin.routes.index')
            ->with('success', 'Data rute berhasil ditambahkan.');
    }

    public function edit(Route $route)
    {
        $terminals = Terminal::where('status', 'active')->get();

        return view('admin.routes.edit', compact('route', 'terminals'));
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'route_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('routes', 'route_code')->ignore($route->id),
            ],
            'origin_terminal_id' => [
                'required',
                'exists:terminals,id',
                'different:destination_terminal_id',
            ],
            'destination_terminal_id' => ['required', 'exists:terminals,id'],
            'distance_km' => ['required', 'numeric', 'min:1'],
            'estimated_duration' => ['required', 'string', 'max:100'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $route->update($validated);

        return redirect()->route('admin.routes.index')
            ->with('success', 'Data rute berhasil diperbarui.');
    }

    public function destroy(Route $route)
    {
        try {
            $route->delete();

            return redirect()->route('admin.routes.index')
                ->with('success', 'Data rute berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.routes.index')
                ->with('error', 'Rute tidak bisa dihapus karena masih digunakan oleh jadwal perjalanan.');
        }
    }
}
