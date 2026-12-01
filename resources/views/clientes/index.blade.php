@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de clientes</h1>

        <a href="{{ route('clientes.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Nuevo cliente
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">

        <table class="w-full border-collapse">

            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Documento</th>
                    <th class="p-3 text-left">Correo</th>
                    <th class="p-3 text-left">Teléfono</th>
                    <th class="p-3 text-left">Dirección</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($clientes as $cliente)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-3">{{ $cliente->id }}</td>
                        <td class="p-3">{{ $cliente->nombre }}</td>
                        <td class="p-3">{{ $cliente->documento }}</td>
                        <td class="p-3">{{ $cliente->email }}</td>
                        <td class="p-3">{{ $cliente->telefono }}</td>
                        <td class="p-3">{{ $cliente->direccion }}</td>

                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2">

                                <a href="{{ route('clientes.edit', $cliente->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Editar
                                </a>

                                <form action="{{ route('clientes.destroy', $cliente->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar este cliente?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded">
                                        Eliminar
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-5 text-center text-gray-500">
                            No hay clientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection
