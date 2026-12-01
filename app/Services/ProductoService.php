<?php

namespace App\Services;

use App\Repositories\ProductoRepository;

class ProductoService
{
    protected $productoRepository;

    public function __construct(ProductoRepository $productoRepository)
    {
        $this->productoRepository = $productoRepository;
    }

    public function obtenerTodos()
    {
        return $this->productoRepository->obtenerTodos();
    }

    public function obtenerPorId($id)
    {
        return $this->productoRepository->obtenerPorId($id);
    }

    public function guardar(array $datos)
    {
        return $this->productoRepository->guardar($datos);
    }

    public function actualizar($id, array $datos)
    {
        return $this->productoRepository->actualizar($id, $datos);
    }

    public function eliminar($id)
    {
        return $this->productoRepository->eliminar($id);
    }
}
