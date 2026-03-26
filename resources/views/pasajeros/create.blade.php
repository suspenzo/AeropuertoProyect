@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-lg">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Registrar Pasajero</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pasajeros.store') }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 border-t-4 border-blue-600">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="vuelo_id">Asignar a Vuelo</label>
            <select name="vuelo_id" id="vuelo_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500" required>
                <option value="">-- Seleccione un Vuelo --</option>
                    @foreach($vuelos as $vuelo)
                    <!-- Muestra el código del vuelo y su destino para que sea fácil elegir -->
                    <option value="{{ $vuelo->id }}">{{ $vuelo->codigo_vuelo ?? 'Vuelo' }} - Origen: {{ $vuelo->origen }} - Destino: {{ $vuelo->destino }}</option>
                    @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_completo">Nombre Completo</label>
            <input type="text" name="nombre_completo" id="nombre_completo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500" placeholder="Ej: Juan Pérez" value="{{ old('nombre_completo') }}" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="dni_pasaporte">DNI o Pasaporte</label>
            <input type="text" name="dni_pasaporte" id="dni_pasaporte" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500" placeholder="Ej: 12345678" value="{{ old('dni_pasaporte') }}" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Correo Electrónico (Opcional)</label>
            <input type="email" name="email" id="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500" placeholder="Ej: juan@email.com" value="{{ old('email') }}">
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Guardar Pasajero</button>
            <a href="{{ route('pasajeros.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">Cancelar</a>
        </div>
    </form>
</div>
@endsection