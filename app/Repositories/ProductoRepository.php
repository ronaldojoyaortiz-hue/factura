<?php

namespace App\Repositories;

use App\Models\Producto;

class ProductoRepository
{
    public function obtenerTodos()
    {
        return Producto::all();
    }

    public function obtenerPorId($id)
    {
        return Producto::findOrFail($id);
    }

    public function guardar(array $datos)
    {
        return Producto::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $registro = Producto::findOrFail($id);
        $registro->update($datos);

        return $registro;
    }

    public function eliminar($id)
    {
        $registro = Producto::findOrFail($id);

        return $registro->delete();
    }
}
