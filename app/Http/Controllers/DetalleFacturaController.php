<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Producto;
use App\Services\DetalleFacturaService;
use Illuminate\Http\Request;

class DetalleFacturaController extends Controller
{
    protected $detalleFacturaService;

    public function __construct(DetalleFacturaService $detalleFacturaService)
    {
        $this->detalleFacturaService = $detalleFacturaService;
    }

    public function index()
    {
        $detalles = $this->detalleFacturaService->obtenerTodos();

        return view('detallefacturas.index', compact('detalles'));
    }

    public function create()
    {
        $facturas = Factura::all();
        $productos = Producto::all();

        return view('detallefacturas.create', compact('facturas', 'productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'factura_id' => 'required|exists:facturas,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $this->detalleFacturaService->guardar($datos);

        return redirect()->route('detallefacturas.index')
            ->with('success', 'Detalle de factura creado correctamente.');
    }

    public function show(string $id)
    {
        $detalleFactura = $this->detalleFacturaService->obtenerPorId($id);

        return view('detallefacturas.show', compact('detalleFactura'));
    }

    public function edit(string $id)
    {
        $detalleFactura = $this->detalleFacturaService->obtenerPorId($id);
        $facturas = Factura::all();
        $productos = Producto::all();

        return view('detallefacturas.edit', compact('detalleFactura', 'facturas', 'productos'));
    }

    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'factura_id' => 'required|exists:facturas,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $this->detalleFacturaService->actualizar($id, $datos);

        return redirect()->route('detallefacturas.index')
            ->with('success', 'Detalle de factura actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $this->detalleFacturaService->eliminar($id);

        return redirect()->route('detallefacturas.index')
            ->with('success', 'Detalle de factura eliminado correctamente.');
    }
}
