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
        Schema::create('historial_postulaciones', function (Blueprint $table) {
            $table->id('id_historial_postulacion');
            $table->unsignedBigInteger('id_postulacion');
            $table->unsignedBigInteger('id_usuario_generador');
            $table->string('estado_anterior', 100)->nullable();
            $table->string('estado_nuevo', 100);
            //create at se usara como fecha de cambio porque se crea al cambiar el estado
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_postulacion')
                ->references('id_postulacion')
                ->on('postulaciones')
                ->onDelete('cascade');
            
            $table->foreign('id_usuario_generador')
                ->references('id_usuario_beneficiario')
                ->on('usuario_beneficiarios')
                ->onDelete('cascade');
            
            // Índices para optimizar consultas (ni la usaran, estoy seguro xdxd)
            $table->index('id_postulacion');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_postulaciones');
    }
};
