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
        Schema::create('historial_publicaciones', function (Blueprint $table) {
            $table->id('id_historial_publicacion');
            $table->unsignedBigInteger('id_publicacion');
            $table->unsignedBigInteger('id_usuario_generador');
            $table->string('titulo_anterior', 100)->nullable();
            $table->string('titulo_nuevo', 100)->nullable();
            $table->text('descripcion_anterior')->nullable();
            $table->text('descripcion_nueva')->nullable();
            $table->string('estado_anterior', 100)->nullable();
            $table->string('estado_nuevo', 100)->nullable();
            //create at se usara como fecha de cambio porque se crea al cambiar algun dato de la publicacion
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_publicacion')
                ->references('id_publicacion')
                ->on('publicaciones')
                ->onDelete('cascade');
            
            $table->foreign('id_usuario_generador')
                ->references('id_usuario_beneficiario')
                ->on('usuario_beneficiarios')
                ->onDelete('cascade');
            
            // Índices 
            $table->index('id_publicacion');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_publicaciones');
    }
};
