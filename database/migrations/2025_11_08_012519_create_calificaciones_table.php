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
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id('id_calificacion');
            $table->unsignedBigInteger('id_postulacion');
            $table->unsignedBigInteger('id_usuario_emisor');
            $table->unsignedBigInteger('id_usuario_receptor');
            $table->tinyInteger('puntaje')->unsigned();
            $table->timestamps();

            //referenciando
            $table->foreign('id_postulacion')->references('id_postulacion')->on('postulaciones')->onDelete('cascade');
            $table->foreign('id_usuario_emisor')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');
            $table->foreign('id_usuario_receptor')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');
            
            //Para que un usuario no pueda calificar más de una vez por postulacion
            $table->unique(['id_postulacion', 'id_usuario_emisor']);

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
