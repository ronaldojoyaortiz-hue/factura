@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detalle de facturas</h1>

        <a href="{{ route('detallefacturas.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Nuevo detalle
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">

        <table class="w-full border-collapse">

            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Factura</th>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Cantidad</th>
                    <th class="p-3 text-left">Precio unitario</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($detalles as $detalle)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-3">{{ $detalle->id }}</td>
                        <td class="p-3">{{ $detalle->factura_id }}</td>
                        <td class="p-3">{{ $detalle->producto_id }}</td>
                        <td class="p-3">{{ $detalle->cantidad }}</td>
                        <td class="p-3">${{ $detalle->precio_unitario }}</td>
                        <td class="p-3">${{ $detalle->total }}</td>

                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2">

                                <a href="{{ route('detallefacturas.edit', $detalle->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Editar
                                </a>

                                <form action="{{ route('detallefacturas.destroy', $detalle->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar este detalle?')">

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
                            No hay detalles registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection

