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
        Schema::create('perfil_categoria', function (Blueprint $table) {
            $table->unsignedBigInteger('id_perfil_empleado');
            $table->unsignedBigInteger('id_categoria');
            $table->timestamps();

            $table->primary(['id_perfil_empleado', 'id_categoria']); //Configurando clave primaria compuesta
            
            //Referenciando
            $table->foreign('id_perfil_empleado')->references('id_perfil_empleado')->on('perfil_empleados')->onDelete('cascade');
            $table->foreign('id_categoria')->references('id_categoria')->on('categorias')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_categoria');
    }
};
