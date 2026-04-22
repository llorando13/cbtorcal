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
        Schema::create('estadisticas_tiro_sb', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('inscripcion_id')
                  ->constrained('inscripciones_sb')
                  ->onDelete('cascade');
        
            $table->integer('posicion_1')->default(0);
            $table->integer('posicion_2')->default(0);
            $table->integer('posicion_3')->default(0);
            $table->integer('posicion_4')->default(0);
            $table->integer('posicion_5')->default(0);
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estadistica_tiros');
    }
};
