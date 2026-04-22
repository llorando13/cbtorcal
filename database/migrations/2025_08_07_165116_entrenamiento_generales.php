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
        Schema::create('entrenamiento_generales', function (Blueprint $table) {
            $table->id();

            // A. Medios tácticos colectivos básicos individuales. 1. Trabajo técnico - táctico.

            $table->tinyInteger('tiempo_util_motor')->nullable(); // 1, 0, -1
            $table->text('obs_tiempo_util')->nullable();

            // B. Trato con los jugadores
            $table->tinyInteger('trato_amigos')->nullable();
            $table->tinyInteger('trato_respeto_normas')->nullable();
            $table->tinyInteger('trato_irrespetuoso')->nullable();
            $table->text('obs_trato_jugadores')->nullable();

            // C. Feedback
            $table->tinyInteger('feedback_individual')->nullable();
            $table->tinyInteger('feedback_colectivo')->nullable();
            $table->tinyInteger('feedback_inmediato')->nullable();
            $table->tinyInteger('feedback_retardado')->nullable();
            $table->text('obs_feedback')->nullable();

            // D. Fases del entrenamiento
            $table->tinyInteger('fase_calentamiento')->nullable();
            $table->tinyInteger('fase_principal')->nullable();
            $table->tinyInteger('fase_vuelta_calma')->nullable();
            $table->text('obs_fases_entrenamiento')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrenamiento_generales');
    }
};
