@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
    <div class="bg-green-600 px-6 py-4">
        <h1 class="text-2xl font-bold text-white">Detalles del Producto</h1>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $producto->nombre }}</h2>
                <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full font-semibold mb-4">
                    {{ $producto->categoria }}
                </span>
                
                <div class="mt-4">
                    <p class="text-gray-500 text-sm uppercase font-bold">Código de Barras</p>
                    <p class="text-gray-800 font-mono text-lg">{{ $producto->codigo_barras ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <div class="mb-4">
                    <p class="text-gray-500 text-sm uppercase font-bold">Precio</p>
                    <p class="text-4xl font-bold text-green-600">${{ number_format($producto->precio, 2) }}</p>
                </div>
                
                <div>
                    <p class="text-gray-500 text-sm uppercase font-bold">Stock Disponible</p>
                    <div class="flex items-center">
                        <span class="text-2xl font-bold {{ $producto->stock > 5 ? 'text-gray-800' : 'text-red-600' }}">
                            {{ $producto->stock }}
                        </span>
                        <span class="ml-2 text-gray-600">unidades</span>
                    </div>
                </div>
            </div>
        </div>

        @if($producto->descripcion)
        <div class="mt-8 pt-6 border-t border-gray-100">
            <p class="text-gray-500 text-sm uppercase font-bold mb-2">Descripción</p>
            <p class="text-gray-700">{{ $producto->descripcion }}</p>
        </div>
        @endif

        <div class="mt-8 flex justify-between items-center pt-6 border-t border-gray-100">
            <a href="{{ route('productos.index') }}" class="text-gray-600 hover:text-gray-900 font-semibold flex items-center">
                ← Volver al inventario
            </a>
            
            <div class="flex gap-3">
                <a href="{{ route('productos.edit', $producto) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow transition">
                    Editar
                </a>
                
                <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar este producto?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow transition">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 