<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('inscripciones_navidad', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('nombre_apellidos_jugador');
            $table->string('dni_jugador');
            $table->date('fecha_nacimiento');
            $table->string('nombre_responsable');
            $table->string('telefono_contacto');
            $table->enum('turnos', ['turno_1', 'turno_2', 'ambos']);
            $table->integer('ingreso')->default(0); // 60 ó 100
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones_navidad');
    }
};
