@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Editar detalle de factura
    </h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">

        <form action="{{ route('detallefacturas.update', $detallefactura->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Factura
                </label>

                <select name="factura_id"
                    class="w-full border rounded px-3 py-2" required>

                    @foreach($facturas as $factura)
                        <option value="{{ $factura->id }}"
                            {{ old('factura_id', $detallefactura->factura_id) == $factura->id ? 'selected' : '' }}>
                            Factura #{{ $factura->id }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Producto
                </label>

                <select name="producto_id"
                    class="w-full border rounded px-3 py-2" required>

                    @foreach($productos as $producto)
                        <option value="{{ $producto->id }}"
                            {{ old('producto_id', $detallefactura->producto_id) == $producto->id ? 'selected' : '' }}>
                            {{ $producto->nombre }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Cantidad
                </label>

                <input type="number" name="cantidad"
                    value="{{ old('cantidad', $detallefactura->cantidad) }}"
                    min="1"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Precio unitario
                </label>

                <input type="number" name="precio_unitario"
                    value="{{ old('precio_unitario', $detallefactura->precio_unitario) }}"
                    step="0.01" min="0"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Actualizar detalle
                </button>

                <a href="{{ route('detallefacturas.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
