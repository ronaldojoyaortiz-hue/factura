@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de facturas</h1>

        <a href="{{ route('facturas.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Nueva factura
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">

        <table class="w-full border-collapse">

            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Cliente</th>
                    <th class="p-3 text-left">Modo de pago</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Impuestos</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($facturas as $factura)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-3">{{ $factura->id }}</td>
                        <td class="p-3">{{ $factura->cliente->nombre ?? 'Sin cliente' }}</td>
                        <td class="p-3">{{ $factura->modo_pago }}</td>
                        <td class="p-3">{{ $factura->estado }}</td>
                        <td class="p-3">{{ $factura->fecha }}</td>
                        <td class="p-3">${{ $factura->impuestos }}</td>
                        <td class="p-3">${{ $factura->total }}</td>

                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2">

                                <a href="{{ route('facturas.edit', $factura->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Editar
                                </a>

                                <form action="{{ route('facturas.destroy', $factura->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar esta factura?')">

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
                        <td colspan="8" class="p-5 text-center text-gray-500">
                            No hay facturas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection
