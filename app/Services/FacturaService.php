<?php

namespace App\Services;

use App\Repositories\FacturaRepository;

class FacturaService
{
    protected $facturaRepository;

    public function __construct(FacturaRepository $facturaRepository)
    {
        $this->facturaRepository = $facturaRepository;
    }

    public function obtenerTodos()
    {
        return $this->facturaRepository->obtenerTodos();
    }

    public function obtenerPorId($id)
    {
        return $this->facturaRepository->obtenerPorId($id);
    }

    public function guardar(array $datos)
    {
        $datos['fecha'] = now()->toDateString();

        return $this->facturaRepository->guardar($datos);
    }

    public function actualizar($id, array $datos)
    {
        return $this->facturaRepository->actualizar($id, $datos);
    }

    public function eliminar($id)
    {
        return $this->facturaRepository->eliminar($id);
    }
}
