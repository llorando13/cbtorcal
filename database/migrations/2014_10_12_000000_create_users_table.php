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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('domicilio')->nullable();
            $table->string('localidad')->nullable();
            $table->string('codigoPostal')->nullable();
            $table->string('provincia')->nullable();
            $table->string('emailComunicaciones')->nullable();
            $table->string('fijo')->nullable();
            $table->string('movil')->nullable();
            $table->string('dni')->nullable()->unique();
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
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
