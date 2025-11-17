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
        Schema::create('categoria_publicacion', function (Blueprint $table) {

            $table->unsignedBigInteger('id_publicacion');
            $table->unsignedBigInteger('id_categoria');
            $table->timestamps();

            $table->primary(['id_publicacion', 'id_categoria']); //Configurando clave primaria compuesta
            //Referenciando
            $table->foreign('id_publicacion')->references('id_publicacion')->on('publicaciones')->onDelete('cascade');
            $table->foreign('id_categoria')->references('id_categoria')->on('categorias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categoria_publicacion');
    }
};
