@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🗑️ Papelera de Vuelos (Cancelados)</h1>
        <a href="{{ route('vuelos.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
            &larr; Volver a Vuelos
        </a>
    </div>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-600 text-white">
                <tr>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Código</th>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Aerolínea</th>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Origen</th>
                    <th class="w-1/6 text-left py-3 px-4 uppercase font-semibold text-sm">Destino</th>
                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($vuelosBorrados as $vuelo)
                <tr class="border-b bg-gray-50">
                    <td class="text-left py-3 px-4 font-semibold text-red-500">{{ $vuelo->codigo_vuelo }}</td>
                    <td class="text-left py-3 px-4">{{ $vuelo->aerolinea->nombre ?? 'N/A' }}</td>
                    <td class="text-left py-3 px-4">{{ $vuelo->origen }}</td>
                    <td class="text-left py-3 px-4">{{ $vuelo->destino }}</td>
                    <td class="text-center py-3 px-4">
                        <form action="{{ route('vuelos.restaurar', $vuelo->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 font-bold shadow">
                                ♻️ Restaurar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500 font-bold">La papelera está vacía. No hay vuelos cancelados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection