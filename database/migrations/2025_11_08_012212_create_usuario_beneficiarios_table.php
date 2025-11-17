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
        Schema::create('usuario_beneficiarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_usuario_beneficiario')->primary();
            $table->string('DNI', 8)->unique();
            $table->enum('rol_usuario',['empleado','empleador']);
            $table->date('fecha_nacimiento');//Para calcular edad
            $table->timestamps();

            //Referenciando
            $table->foreign('id_usuario_beneficiario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_beneficiarios');
    }
};
