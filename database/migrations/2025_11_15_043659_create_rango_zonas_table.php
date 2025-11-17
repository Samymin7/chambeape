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
        Schema::create('rango_zonas', function (Blueprint $table) {
            $table->id('id_rango_zona');
            $table->string('nombre_zona', 100);
            $table->decimal('latitud', 10, 8);
            $table->decimal('longitud', 11, 8);
            $table->decimal('radio_km', 8, 2);
            $table->string('color', 255);
            $table->enum('tipo_zona', ['perfil', 'publicacion']);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps(); // fecha_creacion, fecha_actualizacion
            
            // Índices para mejorar búsquedas geográficas
            $table->index('estado');
            $table->index('tipo_zona');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rango_zonas');
    }
};
