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
            $table->timestamps();
        });

        

    // 2. Luego el "hijo" que lo referencia
        Schema::create('vuelos', function (Blueprint $table) {
            $table->id(); //crea la llave primaria PK autoincrementable
            $table->foreignId('aerolinea_id')->constrained();
            $table->string('codigo_vuelo', 10)->unique();
            $table->string('origen');
            $table->string('destino');
            $table->integer('asientos_disponibles');
            $table->decimal('precio', 8, 2); // 8 dígitos en total, 2 decimales
            $table->softDeletes(); // Esto crea la columna 'deleted_at' en la base de datos
            $table->timestamps(); //crea magicamente "created_at" y "update_at"
        });

        //pasajeros
        Schema::create('pasajeros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vuelo_id')->constrained('vuelos')->onDelete('cascade');
            $table->string('nombre_completo');
            $table->string('dni_pasaporte')->unique();
            $table->string('email')->nullable();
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
        Schema::dropIfExists('vuelos');
    
        // 2. Borramos al final las tablas maestras (Aerolíneas)
        Schema::dropIfExists('aerolineas');

        Schema::dropIfExists('pasajeros');
    }
};
