<?php

namespace App\Services;

use App\Repositories\ClienteRepository;

class ClienteService
{
    protected $clienteRepository;

    public function __construct(ClienteRepository $clienteRepository)
    {
        $this->clienteRepository = $clienteRepository;
    }

    public function obtenerTodos()
    {
        return $this->clienteRepository->obtenerTodos();
    }

    public function obtenerPorId($id)
    {
        return $this->clienteRepository->obtenerPorId($id);
    }

    public function guardar(array $datos)
    {
        return $this->clienteRepository->guardar($datos);
    }

    public function actualizar($id, array $datos)
    {
        return $this->clienteRepository->actualizar($id, $datos);
    }

    public function eliminar($id)
    {
        return $this->clienteRepository->eliminar($id);
    }
}
