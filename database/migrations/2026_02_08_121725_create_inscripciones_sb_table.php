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
        Schema::create('inscripciones_sb', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('nombre_apellidos_jugador', 100);
            $table->string('dni_jugador', 12)->unique();
            $table->date('fecha_nacimiento');
            $table->string('nombre_responsable', 100);
            $table->string('telefono_contacto', 15);
            $table->integer('ingreso')->default(60);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones_sb');
    }
};
