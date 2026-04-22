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
        Schema::create('competiciones', function (Blueprint $table) {
            $table->id();

            /**
             * A. Medios tácticos colectivos básicos individuales
             * 1. Trabajo técnico - táctico
             */

            // a) Defensivo
            $table->tinyInteger('tti_def')->nullable(); // Trabajo técnico-táctico individual defensivo
            $table->text('ttc_def')->nullable();        // Trabajo técnico-táctico colectivo defensivo

            // b) De ataque
            $table->tinyInteger('tti_atq')->nullable(); // Trabajo técnico-táctico individual ataque
            $table->text('ttc_atq')->nullable();        // Trabajo técnico-táctico colectivo ataque

            $table->text('obs_medios_tacticos_individuales')->nullable();

            /**
             * B. Medios tácticos colectivos complejos
             * 1. De defensa
             */
            $table->tinyInteger('defensa_individual')->nullable();
            $table->tinyInteger('defensa_zonal')->nullable();
            $table->tinyInteger('defensa_mixta')->nullable();
            $table->tinyInteger('defensa_presionante')->nullable();

            /**
             * 2. De ataque
             */
            $table->tinyInteger('contra_individual')->nullable();
            $table->tinyInteger('contra_zona')->nullable();
            $table->tinyInteger('contra_mixta')->nullable();
            $table->tinyInteger('contra_presion')->nullable();

            $table->text('obs_medios_tacticos_complejos')->nullable();

            /**
             * C. Feedback
             */
            $table->tinyInteger('feedback_individual')->nullable();
            $table->tinyInteger('feedback_colectivo')->nullable();
            $table->tinyInteger('feedback_inmediato')->nullable();
            $table->tinyInteger('feedback_retardado')->nullable();
            $table->text('obs_feedback')->nullable();

            /**
             * D. Fases del entrenamiento
             */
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
        Schema::dropIfExists('competiciones');
    }
};
