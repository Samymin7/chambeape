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
        Schema::create('perfil_zonas', function (Blueprint $table) {
            $table->id('id_perfil_zona');
            $table->unsignedBigInteger('id_perfil');
            $table->unsignedBigInteger('id_rango_zona');
            $table->enum('tipo_perfil', ['empleado', 'empleador', 'ambos']);
            $table->timestamps();
            
            // Claves foráneas
            $table->foreign('id_perfil')
                ->references('id_perfil')
                ->on('perfiles')
                ->onDelete('cascade');
            
            $table->foreign('id_rango_zona')
                ->references('id_rango_zona')
                ->on('rango_zonas')
                ->onDelete('cascade');
            
            //Para evitar duplicados, no se puede tener mas de un registro con la misma combinacion de perfil, zona y tipo
            $table->unique(['id_perfil', 'id_rango_zona', 'tipo_perfil'], 'unique_perfil_zona_tipo');
            
            // Índice para consultas frecuentes
            $table->index('tipo_perfil');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_zonas');
    }
};
