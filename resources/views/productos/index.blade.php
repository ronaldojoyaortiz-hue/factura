@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de productos</h1>

        <a href="{{ route('productos.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Nuevo producto
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">

        <table class="w-full border-collapse">

            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Descripción</th>
                    <th class="p-3 text-left">Precio</th>
                    <th class="p-3 text-left">Precio compra</th>
                    <th class="p-3 text-left">Stock</th>
                    <th class="p-3 text-left">Categoría</th>
                    <th class="p-3 text-left">Marca</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productos as $producto)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-3">{{ $producto->id }}</td>
                        <td class="p-3">{{ $producto->nombre }}</td>
                        <td class="p-3">{{ $producto->descripcion }}</td>
                        <td class="p-3">${{ $producto->precio }}</td>
                        <td class="p-3">${{ $producto->precio_compra }}</td>
                        <td class="p-3">{{ $producto->stock }}</td>
                        <td class="p-3">{{ $producto->categoria }}</td>
                        <td class="p-3">{{ $producto->marca }}</td>
                        <td class="p-3">{{ $producto->estado ? 'Activo' : 'Inactivo' }}</td>

                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2">

                                <a href="{{ route('productos.edit', $producto->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Editar
                                </a>

                                <form action="{{ route('productos.destroy', $producto->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar este producto?')">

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
                        <td colspan="11" class="p-5 text-center text-gray-500">
                            No hay productos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection
