<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Terminal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TerminalController extends Controller
{
    public function index(Request $request)
    {
        $terminals = Terminal::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('terminal_code', 'like', "%{$search}%")
                      ->orWhere('terminal_name', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.terminals.index', compact('terminals'));
    }

    public function create()
    {
        return view('admin.terminals.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'terminal_code' => ['required', 'string', 'max:50', 'unique:terminals,terminal_code'],
            'terminal_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Terminal::create($validated);

        return redirect()
            ->route('admin.terminals.index')
            ->with('success', 'Data terminal berhasil ditambahkan.');
    }

    public function edit(Terminal $terminal)
    {
        return view('admin.terminals.edit', compact('terminal'));
    }

    public function update(Request $request, Terminal $terminal)
    {
        $validated = $request->validate([
            'terminal_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('terminals', 'terminal_code')->ignore($terminal->id),
            ],
            'terminal_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $terminal->update($validated);

        return redirect()
            ->route('admin.terminals.index')
            ->with('success', 'Data terminal berhasil diperbarui.');
    }

    public function destroy(Terminal $terminal)
    {
        try {
            $terminal->delete();

            return redirect()
                ->route('admin.terminals.index')
                ->with('success', 'Data terminal berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('admin.terminals.index')
                ->with('error', 'Terminal tidak bisa dihapus karena masih digunakan oleh data rute.');
        }
    }
}
