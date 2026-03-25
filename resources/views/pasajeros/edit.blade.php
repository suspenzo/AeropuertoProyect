@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-lg">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Editar Pasajero</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pasajeros.update', $pasajero->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 border-t-4 border-yellow-500">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="nombre_completo">Nombre Completo</label>
            <input type="text" name="nombre_completo" id="nombre_completo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-yellow-500" value="{{ $pasajero->nombre_completo }}" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="dni_pasaporte">DNI o Pasaporte</label>
            <input type="text" name="dni_pasaporte" id="dni_pasaporte" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-yellow-500" value="{{ $pasajero->dni_pasaporte }}" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Correo Electrónico (Opcional)</label>
            <input type="email" name="email" id="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-yellow-500" value="{{ $pasajero->email }}">
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Actualizar Pasajero</button>
            <a href="{{ route('pasajeros.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-gray-800">Cancelar</a>
        </div>
    </form>
</div>
@endsection