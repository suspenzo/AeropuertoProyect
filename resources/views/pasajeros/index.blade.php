@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🧑‍🤝‍🧑 Gestión de Pasajeros</h1>
        <a href="{{ route('pasajeros.papelera') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 font-bold shadow">
        🗑️ Ver Papelera
    </a>
        <a href="{{ route('pasajeros.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
            + Nuevo Pasajero
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="w-1/4 text-left py-3 px-4 uppercase font-semibold text-sm">Vuelo</th>
                    <th class="w-1/4 text-left py-3 px-4 uppercase font-semibold text-sm">Nombre Completo</th>
                    <th class="w-1/4 text-left py-3 px-4 uppercase font-semibold text-sm">DNI / Pasaporte</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @foreach($pasajeros as $pasajero)
                <tr class="border-b hover:bg-gray-50">
                    <td class="text-left py-3 px-4">{{ $pasajero->vuelo->origen ?? 'Sin asignar' }} - {{ $pasajero->vuelo->destino ?? 'Sin asignar' }}</td>
                    <td class="text-left py-3 px-4 font-semibold">{{ $pasajero->nombre_completo }}</td>
                    <td class="text-left py-3 px-4">{{ $pasajero->dni_pasaporte }}</td>
                    <td class="text-left py-3 px-4">{{ $pasajero->email ?? 'No registrado' }}</td>
                    <td class="text-center py-3 px-4 flex justify-center space-x-2">
                        <a href="{{ route('pasajeros.edit', $pasajero->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Editar</a>
                        <form action="{{ route('pasajeros.destroy', $pasajero->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este pasajero?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection