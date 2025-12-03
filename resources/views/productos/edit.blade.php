@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Producto: <span class="text-green-600">{{ $producto->nombre }}</span></h1>
    
    <form action="{{ route('productos.update', $producto) }}" method="POST">
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Categoría *</label>
            <select name="categoria" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
                <option value="">Seleccionar...</option>
                @foreach(['Bebidas', 'Lácteos', 'Snacks', 'Limpieza', 'Otros'] as $cat)
                    <option value="{{ $cat }}" {{ $producto->categoria == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Precio *</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Código de Barras</label>
            <input type="text" name="codigo_barras" value="{{ old('codigo_barras', $producto->codigo_barras) }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('productos.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancelar</a>
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Actualizar</button>
        </div>
    </form>
</div>
@endsection