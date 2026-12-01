@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Editar cliente
    </h1>

    <div class="bg-white shadow rounded-lg p-6">

        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nombre</label>
                <input type="text" name="nombre"
                    value="{{ old('nombre', $cliente->nombre) }}"
                    class="w-full border rounded px-3 py-2"
                    required>
                @error('nombre')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Documento</label>
                <input type="text" name="documento"
                    value="{{ old('documento', $cliente->documento) }}"
                    class="w-full border rounded px-3 py-2"
                    required>
                @error('documento')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Correo electrónico</label>
                <input type="email" name="email"
                    value="{{ old('email', $cliente->email) }}"
                    class="w-full border rounded px-3 py-2">
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Teléfono</label>
                <input type="text" name="telefono"
                    value="{{ old('telefono', $cliente->telefono) }}"
                    class="w-full border rounded px-3 py-2">
                @error('telefono')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Dirección</label>
                <input type="text" name="direccion"
                    value="{{ old('direccion', $cliente->direccion) }}"
                    class="w-full border rounded px-3 py-2">
                @error('direccion')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Actualizar cliente
                </button>

                <a href="{{ route('clientes.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
