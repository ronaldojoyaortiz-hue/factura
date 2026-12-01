<?php

namespace App\Http\Controllers;

use App\Services\ProductoService;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    protected $productoService;

    public function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
    }

    public function index()
    {
        $productos = $this->productoService->obtenerTodos();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'precio_compra' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria' => 'required|string|max:100',
            'marca' => 'required|string|max:100',
            'estado' => 'required|boolean',
        ]);

        $this->productoService->guardar($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(string $id)
    {
        $producto = $this->productoService->obtenerPorId($id);

        return view('productos.show', compact('producto'));
    }

    public function edit(string $id)
    {
        $producto = $this->productoService->obtenerPorId($id);

        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'precio_compra' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria' => 'required|string|max:100',
            'marca' => 'required|string|max:100',
            'estado' => 'required|boolean',
        ]);

        $this->productoService->actualizar($id, $datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $this->productoService->eliminar($id);

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
