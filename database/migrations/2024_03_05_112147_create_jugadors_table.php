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
        Schema::create('jugadors', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->nullable();
            $table->string('apellidos')->nullable();
            $table->string('foto')->nullable();
            $table->string('sexo')->nullable();
            $table->date('fechaNacimiento')->nullable();
            $table->string('centroProcedencia')->nullable();
            $table->string('cdProcedencia')->nullable();
            $table->string('tallaPantalon')->nullable();
            $table->string('tallaCamiseta')->nullable();
            $table->integer('dorsal')->nullable();
            $table->string('nameCamiseta')->nullable(); //En mayuscula siempre porfa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jugadors');
    }
};
