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
        Schema::create('vuelos', function (Blueprint $table) {
            $table->id(); //crea la llave primaria PK autoincrementable
            $table->string('codigo_vuelo', 10)->unique();
            $table->string('origen');
            $table->string('destino');
            $table->integer('asientos_disponibles');
            $table->decimal('precio', 8, 2); // 8 dígitos en total, 2 decimales
            $table->timestamps(); //crea magicamente "created_at" y "update_at"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vuelos');
    }
};
