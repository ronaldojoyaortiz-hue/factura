<?php

namespace App\Repositories;

use App\Models\DetalleFactura;

class DetalleFacturaRepository
{
    public function obtenerTodos()
    {
        return DetalleFactura::with(['factura', 'producto'])->get();
    }

    public function obtenerPorId($id)
    {
        return DetalleFactura::with(['factura', 'producto'])->findOrFail($id);
    }

    public function guardar(array $datos)
    {
        return DetalleFactura::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $registro = DetalleFactura::findOrFail($id);
        $datos['total'] = $datos['cantidad'] * $datos['precio_unitario'];

        $registro->update($datos);

        return $registro;
    }

    public function eliminar($id)
    {
        $registro = DetalleFactura::findOrFail($id);

        return $registro->delete();
    }
}
