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
        Schema::create('publicaciones', function (Blueprint $table) {
            $table->id('id_publicacion');
            $table->unsignedBigInteger('id_usuario_empleador');
            $table->string('titulo', 200);
            $table->text('descripcion');
            $table->text('foto')->nullable(); //Ruta de la foto referencial del trabajo o lugar (que es opcional)
            //Ya no se necesita ubicacion, porque se maneja con las zonas implementadas en las publicaciones
            $table->enum('estado', ['activa', 'tomada', 'cerrada'])->default('activa');
            $table->date('fecha_finalizacion')->nullable();
            $table->timestamps();

            //Referenciando
            $table->foreign('id_usuario_empleador')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');
            //Creando index para acelelerar consultas
            $table->index(['estado', 'fecha_finalizacion']);
            $table->index('ubicacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicaciones');
    }
};
