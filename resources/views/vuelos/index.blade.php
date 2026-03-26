@extends('layouts.app') 
@section('title', 'Lista de Vuelos')
@section('content') 
<div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    
        <h1 class="text-3xl font-bold mb-6 text-blue-900 border-b pb-4">Vuelos Disponibles ({{ count($vuelos) }})
        </h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex justify-between items-center">
            <form action="{{ route('vuelos.index') }}" method="GET" class="flex gap-2 w-full max-w-md">
                <input type="text" name="buscar" value="{{ $buscar }}" 
                placeholder="Buscar por código, origen o destino..." 
                class="w-full border border-gray-300 p-2 rounded-l focus:outline-none focus:border-blue-500 shadow-sm">
        
                <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-r hover:bg-black transition shadow-sm font">
                    Buscar
                </button>

                @if($buscar)
                    <a href="{{ route('vuelos.index') }}" class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600 shadow-md font-bold">
                        Limpiar
                    </a>
                @endif
            </form>

            <a href="{{ route('vuelos.dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 shadow-md font-bold">
                Dashboard Vuelos
            </a>

            <a href="{{ route('vuelos.papelera') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 font-bold shadow">
                🗑️ Ver Papelera
            </a>

            <a href="{{ route('vuelos.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 shadow-md font-bold">
                + Nuevo Vuelo
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-600 text-white">
                        <th class="p-3 border">Código</th>
                        <th class="p-3 border">Aerolinea</th>
                        <th class="p-3 border">Origen</th>
                        <th class="p-3 border">Destino</th>
                        <th class="p-3 border">Asientos</th>
                        <th class="p-3 border text-right">Precio</th>
                        <th class="p-3 border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($vuelos as $vuelo)
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="p-3 border font-mono font-bold text-blue-700">{{ $vuelo->codigo_vuelo }}</td>
                        <td class="p-3 border">{{ $vuelo->aerolinea->nombre ?? 'Sin asignar' }}</td>
                        <td class="p-3 border">{{ $vuelo->origen }}</td>
                        <td class="p-3 border">{{ $vuelo->destino }}</td>
                        <td class="p-3 border text-center">{{       $vuelo->asientos_disponibles }}</td>
                        <td class="p-3 border text-right font-bold text-green-600">
                            {{ number_format($vuelo->precio, 2) }} Bs.
                        </td>
                        <td class="p-3 border text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('vuelos.edit', $vuelo->id) }}" class="bg-yellow-500 text-white font-bold py-1 px-3 rounded hover:bg-yellow-600 transition duration-300">
                                    Editar
                                </a>
                                <form action="{{ route('vuelos.destroy', $vuelo->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este vuelo?');">
                                    @csrf
                                    @method('DELETE')           <button         type="submit" class="bg-red-500 text-white font-bold py-1 px-3 rounded hover:bg-red-700 transition duration-300">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
</div>


@endsection



