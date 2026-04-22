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
        Schema::create('actividad_inscripcion_sb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_sb_id')
                ->constrained('inscripciones_sb')
                ->onDelete('cascade');
        
            $table->foreignId('actividad_id')
                ->constrained('actividades')
                ->onDelete('cascade');
        
            $table->timestamps();
        
            $table->unique(['inscripcion_sb_id', 'actividad_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividad_inscripcion_sb');
    }
};
