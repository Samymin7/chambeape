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
        Schema::create('interseccion_zonas', function (Blueprint $table) {
            $table->id('id_interseccion');
            $table->unsignedBigInteger('id_rango_zona_1');
            $table->unsignedBigInteger('id_rango_zona_2');
            $table->enum('tipo_interseccion', ['perfil_perfil','perfil_publicacion']);
            $table->boolean('notificacion_enviada')->default(false)->nullable();//nullable para testeos, no es critico que no se envie la notificacion
            $table->timestamp('fecha_notificacion')->nullable();
            $table->timestamps();//create at funcionara como fecha de deteccion de interseccion porque se crea al detectar la interseccion
            
            // Foreign keys
            $table->foreign('id_rango_zona_1')
                ->references('id_rango_zona')
                ->on('rango_zonas')
                ->onDelete('cascade');
            
            $table->foreign('id_rango_zona_2')
                ->references('id_rango_zona')
                ->on('rango_zonas')
                ->onDelete('cascade');
            
            
            $table->unique(['id_rango_zona_1', 'id_rango_zona_2'], 'unique_interseccion_zonas');
            
            // Índice para búsquedas bidireccionales
            $table->index('notificacion_enviada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interseccion_zonas');
    }
};
