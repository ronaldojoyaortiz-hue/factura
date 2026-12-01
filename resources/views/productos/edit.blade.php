@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Editar producto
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

        <form action="{{ route('productos.update', $producto->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Nombre del producto
                </label>

                <input type="text" name="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Descripción
                </label>

                <textarea name="descripcion"
                    class="w-full border rounded px-3 py-2">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Precio
                </label>

                <input type="number" name="precio"
                    value="{{ old('precio', $producto->precio) }}"
                    step="0.01" min="0"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Precio de compra</label>
                <input type="number" name="precio_compra"
                    value="{{ old('precio_compra', $producto->precio_compra) }}"
                    step="0.01" min="0" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Stock
                </label>

                <input type="number" name="stock"
                    value="{{ old('stock', $producto->stock) }}"
                    min="0"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Categoría</label>
                <input type="text" name="categoria"
                    value="{{ old('categoria', $producto->categoria) }}"
                    maxlength="100" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Marca</label>
                <input type="text" name="marca"
                    value="{{ old('marca', $producto->marca) }}"
                    maxlength="100" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Estado</label>
                <select name="estado" class="w-full border rounded px-3 py-2" required>
                    <option value="1" {{ (string) old('estado', (int) $producto->estado) === '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ (string) old('estado', (int) $producto->estado) === '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Actualizar producto
                </button>

                <a href="{{ route('productos.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

</div>

@endsection

