<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();

        $clientes = Cliente::query()
            ->withCount('ventas')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nombre', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('documento', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('activo', true))
            ->when($status === 'inactive', fn ($query) => $query->where('activo', false))
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'search', 'status'));
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $cliente = Cliente::create([
            ...$data,
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()
            ->route('clientes.index')
            ->with('success', "Cliente {$cliente->nombre} registrado correctamente.");
    }

    public function show(Cliente $cliente): View
    {
        $cliente->load('ventas');

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update([
            ...$this->validatedData($request),
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()
            ->route('clientes.index')
            ->with('success', "Cliente {$cliente->nombre} actualizado correctamente.");
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->ventas()->exists()) {
            return redirect()
                ->route('clientes.index')
                ->with('error', 'No se puede eliminar un cliente que tiene ventas asociadas.');
        }

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'documento' => ['nullable', 'string', 'max:50'],
            'activo' => ['boolean'],
        ]);
    }
}
