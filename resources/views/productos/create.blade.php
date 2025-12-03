@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Registrar Nuevo Producto</h1>
    
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Categoría *</label>
            <select name="categoria" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
                <option value="">Seleccionar...</option>
                <option value="Bebidas">Bebidas</option>
                <option value="Lácteos">Lácteos</option>
                <option value="Snacks">Snacks</option>
                <option value="Limpieza">Limpieza</option>
                <option value="Otros">Otros</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Precio *</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock') }}" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" required>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Código de Barras</label>
            <input type="text" name="codigo_barras" class="w-full border rounded px-3 py-2 outline-none focus:border-green-500" placeholder="Ej: 7501234567890">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('productos.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancelar</a>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Guardar</button>
        </div>
    </form>
</div>
@endsection