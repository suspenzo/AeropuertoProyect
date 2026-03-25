@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">✈️ Gestión de Aerolíneas</h1>
        <a href="{{ route('aerolineas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
            + Nueva Aerolínea
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded my-6">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="w-1/4 text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Nombre</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Código IATA</th>
                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @foreach($aerolineas as $aerolinea)
                <tr>
                    <td class="text-left py-3 px-4">{{ $aerolinea->id }}</td>
                    <td class="text-left py-3 px-4">{{ $aerolinea->nombre }}</td>
                    <td class="text-left py-3 px-4 font-bold">{{ $aerolinea->codigo_iata }}</td>
                    <td class="text-center py-3 px-4 flex justify-center space-x-2">
                        <a href="{{ route('aerolineas.edit', $aerolinea->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Editar</a>
                        <form action="{{ route('aerolineas.destroy', $aerolinea->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta aerolínea?');">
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