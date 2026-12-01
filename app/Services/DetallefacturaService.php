<?php

namespace App\Services;

use App\Repositories\DetalleFacturaRepository;

class DetalleFacturaService
{
    protected $detalleFacturaRepository;

    public function __construct(DetalleFacturaRepository $detalleFacturaRepository)
    {
        $this->detalleFacturaRepository = $detalleFacturaRepository;
    }

    public function obtenerTodos()
    {
        return $this->detalleFacturaRepository->obtenerTodos();
    }

    public function obtenerPorId($id)
    {
        return $this->detalleFacturaRepository->obtenerPorId($id);
    }

    public function guardar(array $datos)
    {
        $datos['total'] = $datos['cantidad'] * $datos['precio_unitario'];

        return $this->detalleFacturaRepository->guardar($datos);
    }

    public function actualizar($id, array $datos)
    {
        $datos['total'] = $datos['cantidad'] * $datos['precio_unitario'];

        return $this->detalleFacturaRepository->actualizar($id, $datos);
    }

    public function eliminar($id)
    {
        return $this->detalleFacturaRepository->eliminar($id);
    }
}
