@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Registrar factura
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

        <form action="{{ route('facturas.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Cliente
                </label>

                <select name="cliente_id"
                    class="w-full border rounded px-3 py-2" required>

                    <option value="">Seleccione un cliente</option>

                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}"
                            {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nombre }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Modo de pago
                </label>

                <input type="text" name="modo_pago"
                    value="{{ old('modo_pago') }}"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Estado
                </label>

                <select name="estado"
                    class="w-full border rounded px-3 py-2" required>

                    <option value="">Seleccione el estado</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Pagada">Pagada</option>
                    <option value="Anulada">Anulada</option>

                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Impuestos
                </label>

                <input type="number" name="impuestos"
                    value="{{ old('impuestos', 0) }}"
                    step="0.01" min="0"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Total
                </label>

                <input type="number" name="total"
                    value="{{ old('total') }}"
                    step="0.01" min="0"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Guardar factura
                </button>

                <a href="{{ route('facturas.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
