<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nuevo Vuelo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">
    
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg border-t-4 border-blue-600">
        
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-3xl font-bold text-blue-900">Registrar Nuevo Vuelo</h1>
            <a href="{{ route('vuelos.index') }}" class="text-blue-500 hover:text-blue-700 font-semibold underline">
                &larr; Volver a la lista
            </a>
        </div>

        <form action="{{ route('vuelos.store') }}" method="POST">
            
            @csrf 

            <div class="grid grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Código de Vuelo</label>
                    <input type="text" name="codigo_vuelo" placeholder="Ej: V-1050" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Aerolínea Responsable</label>
                    <select name="aerolinea_id" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required>
                        <option value="">-- Seleccione Aerolínea --</option>
                            @foreach($aerolineas as $a)
                                <option value="{{ $a->id }}">{{ $a->nombre }} ({{ $a->codigo_iata }})</option>
                            @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">Asientos Disponibles</label>
                    <input type="number" name="asientos_disponibles" placeholder="Ej: 150" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Ciudad de Origen</label>
                    <input type="text" name="origen" placeholder="Ej: Santa Cruz" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Ciudad de Destino</label>
                    <input type="text" name="destino" placeholder="Ej: La Paz" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Precio (Bs.)</label>
                <input type="number" step="0.01" name="precio" placeholder="Ej: 450.50" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required>
            </div>


            <!-- Codigo que ya existe tambien en edit.blade.php-->
<!-- Codigo para mostrar en caso de error de guardado -->
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700 transition duration-300 shadow-md">
                    Guardar Vuelo
                </button>
            </div>
        </form>
    </div>
</body>
</html>
