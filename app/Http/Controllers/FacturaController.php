<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Services\FacturaService;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    protected $facturaService;

    public function __construct(FacturaService $facturaService)
    {
        $this->facturaService = $facturaService;
    }

    public function index()
    {
        $facturas = $this->facturaService->obtenerTodos();

        return view('facturas.index', compact('facturas'));
    }

    public function create()
    {
        $clientes = Cliente::all();

        return view('facturas.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'modo_pago' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'impuestos' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        $this->facturaService->guardar($datos);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura creada correctamente.');
    }

    public function show(string $id)
    {
        $factura = $this->facturaService->obtenerPorId($id);

        return view('facturas.show', compact('factura'));
    }

    public function edit(string $id)
    {
        $factura = $this->facturaService->obtenerPorId($id);
        $clientes = Cliente::all();

        return view('facturas.edit', compact('factura', 'clientes'));
    }

    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'modo_pago' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'impuestos' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        $this->facturaService->actualizar($id, $datos);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura actualizada correctamente.');
    }

    public function destroy(string $id)
    {
        $this->facturaService->eliminar($id);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura eliminada correctamente.');
    }
}
