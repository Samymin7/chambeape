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
        Schema::create('perfil_empleados', function (Blueprint $table) {
            $table->unsignedBigInteger('id_perfil_empleado')->primary();
            $table->text('descripcion')->nullable();
            $table->timestamps(); 

            //Referenciando
            $table->foreign('id_perfil_empleado')->references('id_perfil')->on('perfiles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_empleados');
    }
};
