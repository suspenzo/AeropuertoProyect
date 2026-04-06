<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Creamos primero el "padre"
        Schema::create('aerolineas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_iata');
            $table->softDeletes();
            $table->timestamps();
        });

        //naves
        Schema::create('naves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aerolinea_id')->constrained('aerolineas')->onDelete('cascade');
            $table->string('matricula', 10)->unique(); // Ej: CP-1024
            $table->string('modelo', 50);              // Ej: Boeing 737
            $table->integer('capacidad');              // Ej: 180
            $table->softDeletes();
            $table->timestamps();
        });

        //rutas
        Schema::create('rutas', function (Blueprint $table) {
            $table->id();
            $table->string('origen');
            $table->string('destino');
            $table->integer('duracion_estimada_minutos');
            $table->integer('distancia_km');
            $table->softDeletes();
            $table->timestamps();
        });

        // 2. Luego el "hijo" que lo referencia
        Schema::create('vuelos', function (Blueprint $table) {
            $table->id(); //crea la llave primaria PK autoincrementable
            $table->foreignId('aerolinea_id')->constrained();
            $table->foreignId('nave_id')->nullable()->constrained('naves');
            $table->foreignId('ruta_id')->constrained('rutas');
            $table->dateTime('fecha_salida')->nullable();
            $table->dateTime('fecha_llegada')->nullable();
            $table->string('codigo_vuelo', 10)->unique();
            $table->string('origen');
            $table->string('destino');
            $table->string('estado')->default('Programado');
            $table->integer('asientos_disponibles');
            $table->decimal('precio', 8, 2); // 8 dígitos en total, 2 decimales
            $table->softDeletes(); // Esto crea la columna 'deleted_at' en la base de datos
            $table->timestamps(); //crea magicamente "created_at" y "update_at"
        });

        //pasajeros
        Schema::create('pasajeros', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_completo');
            $table->string('dni_pasaporte')->unique();
            $table->string('email')->nullable();
            $table->softDeletes(); 
            $table->timestamps();
        });

        //reservas
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            // Relaciones (Claves foráneas)
            $table->foreignId('vuelo_id')->constrained('vuelos')->onDelete('cascade');
            $table->foreignId('pasajero_id')->constrained('pasajeros')->onDelete('cascade');
            
            $table->string('codigo_reserva')->unique(); // Ej: RES-9921
            $table->string('asiento', 10);
            $table->enum('estado', ['Confirmada', 'Cancelada', 'Check-in'])->default('Confirmada');
            $table->softDeletes();
            $table->timestamps();
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Borramos primero lo que depende de otros (Vuelos)
        Schema::dropIfExists('reservas');
        Schema::dropIfExists('pasajeros');
        Schema::dropIfExists('vuelos');
        Schema::dropIfExists('rutas');
        Schema::dropIfExists('naves');
        // 2. Borramos al final las tablas maestras (Aerolíneas)
        Schema::dropIfExists('aerolineas');

        
    }
};
