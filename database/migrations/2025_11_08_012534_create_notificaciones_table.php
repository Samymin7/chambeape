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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id('id_notificacion');
            $table->unsignedBigInteger('id_postulacion')->nullable();
            $table->unsignedBigInteger('id_usuario_emisor');
            $table->unsignedBigInteger('id_usuario_receptor');
            $table->enum('tipo_notificacion', ['nueva_postulacion','postulacion_aceptada','postulacion_rechazada','sistema']);
            $table->string('titulo', 200);
            $table->text('mensaje');
            $table->timestamp('fecha_envio')->useCurrent();
            $table->boolean('leido')->default(false);

            $table->timestamps();

            //Referenciando
            $table->foreign('id_postulacion')->references('id_postulacion')->on('postulaciones')->onDelete('cascade');
            $table->foreign('id_usuario_emisor')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');
            $table->foreign('id_usuario_receptor')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');

            //Creando indices para optimizar consultas
            $table->index(['id_usuario_receptor', 'leido']);
            $table->index('fecha_envio');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
