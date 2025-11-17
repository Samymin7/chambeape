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
        Schema::create('perfiles', function (Blueprint $table) {
            $table->id('id_perfil');
            $table->unsignedBigInteger('id_usuario_beneficiario')->unique();
            $table->string('foto', 255)->nullable();//Se almacena la ruta de la foto
            $table->timestamps();
            //Referenciando
            $table->foreign('id_usuario_beneficiario')->references('id_usuario_beneficiario')->on('usuario_beneficiarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles');
    }
};
