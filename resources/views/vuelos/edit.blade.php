@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vuelo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg border-t-4 border-yellow-500">
        
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-3xl font-bold text-gray-800">Editar Vuelo: {{ $vuelo->codigo_vuelo }}</h1>
            <a href="{{ route('vuelos.index') }}" class="text-blue-500 hover:text-blue-700 font-semibold underline">
                &larr; Cancelar y Volver
            </a>
        </div>


        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vuelos.update', $vuelo->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="grid grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Código de Vuelo</label>
                    <input type="text" name="codigo_vuelo" value="{{ $vuelo->codigo_vuelo }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-yellow-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Asientos Disponibles</label>
                    <input type="number" name="asientos_disponibles" value="{{ $vuelo->asientos_disponibles }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-yellow-500" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Ciudad de Origen</label>
                    <input type="text" name="origen" value="{{ $vuelo->origen }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-yellow-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Ciudad de Destino</label>
                    <input type="text" name="destino" value="{{ $vuelo->destino }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-yellow-500" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Precio (Bs.)</label>
                <input type="number" step="0.01" name="precio" value="{{ $vuelo->precio }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-yellow-500" required>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-yellow-500 text-white font-bold py-2 px-6 rounded hover:bg-yellow-600 transition duration-300 shadow-md">
                    Actualizar Vuelo
                </button>
            </div>
        </form>
    </div>
</body>
</html>
@endsection