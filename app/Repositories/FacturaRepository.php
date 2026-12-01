<?php

namespace App\Repositories;

use App\Models\Factura;

class FacturaRepository
{
    public function obtenerTodos()
    {
        return Factura::with('cliente')->get();
    }

    public function obtenerPorId($id)
    {
        return Factura::with(['cliente', 'detalles.producto'])->findOrFail($id);
    }

    public function guardar(array $datos)
    {
        return Factura::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $registro = Factura::findOrFail($id);
        $registro->update($datos);

        return $registro;
    }

    public function eliminar($id)
    {
        $registro = Factura::findOrFail($id);

        return $registro->delete();
    }
}
