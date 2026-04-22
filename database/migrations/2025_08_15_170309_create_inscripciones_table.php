<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();

            // Datos del usuario (tutor)
            $table->string('nombre_tutor')->nullable();
            $table->string('email_tutor')->nullable();
            $table->string('domicilio_tutor')->nullable();
            $table->string('localidad_tutor')->nullable();
            $table->string('codigoPostal_tutor')->nullable();
            $table->string('provincia_tutor')->nullable();
            $table->string('emailComunicaciones_tutor')->nullable();
            $table->string('fijo_tutor')->nullable();
            $table->string('movil_tutor')->nullable();
            $table->string('dni_tutor')->nullable();
            $table->boolean('responsabilidad')->nullable();
            $table->boolean('proteccionDatosRedes')->nullable();
            $table->boolean('proteccionDatosTablon')->nullable();
            $table->boolean('proteccionDatosMaterial')->nullable();
            $table->boolean('proteccionDatosEntidades')->nullable();
            $table->boolean('proteccionDatosMedios')->nullable();
            $table->boolean('consentimientoPago')->nullable();
            $table->boolean('hijoMayor')->nullable();
            $table->string('nameHijoMayor')->nullable();
            $table->string('titularCuenta')->nullable();
            $table->string('iban')->nullable();
            $table->string('nSerie')->nullable();

            // Datos del jugador (niño/a)
            $table->string('nombre_jugador')->nullable();
            $table->string('apellidos_jugador')->nullable();
            $table->string('foto_jugador')->nullable();
            $table->string('sexo_jugador')->nullable();
            $table->date('fechaNacimiento_jugador')->nullable();
            $table->string('centroProcedencia')->nullable();
            $table->string('cdProcedencia')->nullable();
            $table->string('tallaPantalon')->nullable();
            $table->string('tallaCamiseta')->nullable();
            $table->integer('dorsal')->nullable();
            $table->string('nameCamiseta')->nullable();

            // Relaciones opcionales
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('jugador_id')->nullable()->constrained('jugadors')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
