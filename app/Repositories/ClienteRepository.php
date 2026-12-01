<?php

namespace App\Repositories;

use App\Models\Cliente;

class ClienteRepository
{
    public function obtenerTodos()
    {
        return Cliente::all();
    }

    public function obtenerPorId($id)
    {
        return Cliente::findOrFail($id);
    }

    public function guardar(array $datos)
    {
        return Cliente::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $registro = Cliente::findOrFail($id);
        $registro->update($datos);

        return $registro;
    }

    public function eliminar($id)
    {
        $registro = Cliente::findOrFail($id);

        return $registro->delete();
    }
}
