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
        Schema::table('jugador_habilidads', function (Blueprint $table) {
            $table->string('equipo')->after('Nota_Media');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jugador_habilidads', function (Blueprint $table) {
            $table->drop('equipo');
        });
    }
};
