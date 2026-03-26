@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🗑️ Papelera de Pasajeros (Cancelados)</h1>
        <a href="{{ route('pasajeros.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
            &larr; Volver a Pasajeros
        </a>
    </div>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-600 text-white">
                <tr>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Vuelo Anterior</th>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Nombre Completo</th>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">DNI / Pasaporte</th>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($pasajerosBorrados as $pasajero)
                <tr class="border-b bg-gray-50">
                    <td class="text-left py-3 px-4 font-semibold text-red-500">{{ $pasajero->vuelo->codigo_vuelo->destino ?? 'Sin asignar'}} - {{ $pasajero->vuelo->destino ?? '' }}</td>
                    <td class="text-left py-3 px-4">{{ $pasajero->nombre_completo }}</td>
                    <td class="text-left py-3 px-4">{{ $pasajero->dni_pasaporte }}</td>
                    <td class="text-left py-3 px-4">{{ $pasajero->email ?? 'No registrado' }}</td>
                    <td class="text-center py-3 px-4">
                        <form action="{{ route('pasajeros.restaurar', $pasajero->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 font-bold shadow">
                                ♻️ Restaurar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500 font-bold">La papelera está vacía. No hay pasajeros cancelados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection