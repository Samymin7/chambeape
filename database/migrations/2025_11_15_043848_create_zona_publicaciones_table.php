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
        Schema::create('zona_publicaciones', function (Blueprint $table) {
            $table->id('id_zona_publicacion');
            $table->unsignedBigInteger('id_rango_zona');
            $table->unsignedBigInteger('id_publicacion');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_publicacion')
                ->references('id_publicacion')
                ->on('publicaciones')
                ->onDelete('cascade');
            
            $table->foreign('id_rango_zona')
                ->references('id_rango_zona')
                ->on('rango_zonas')
                ->onDelete('cascade');
            
        
            $table->unique('id_rango_zona', 'unique_rango_zona_publicacion');
            
            // Índice para búsquedas por publicación
            $table->index('id_publicacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zona_publicaciones');
    }
};
