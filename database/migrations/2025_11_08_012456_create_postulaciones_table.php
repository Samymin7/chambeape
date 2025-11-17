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
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id('id_postulacion');
            $table->unsignedBigInteger('id_usuario_empleado');
            $table->unsignedBigInteger('id_publicacion');
            $table->enum('estado', ['pendiente', 'aceptada', 'rechazada'])->default('pendiente');
            //create at funcionara como fecha de postulacion porque se crea al postularse
            $table->timestamps();

            //Referenciando
            $table->foreign('id_usuario_empleado')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');
            $table->foreign('id_publicacion')->references('id_publicacion')->on('publicaciones')->onDelete('cascade');
            
            $table->unique(['id_usuario_empleado', 'id_publicacion']); //Para que no se dupliquen postulaciones del mismo usuario a la misma publicacion

            //creando indices para optimizar consultas
            $table->index('id_usuario_empleado');
            $table->index('id_publicacion');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
    }
};
