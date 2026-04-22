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
        Schema::table('comportamiento', function (Blueprint $table) {
            $table->string('nombre');
            $table->integer('dias_asistencia');
            $table->float('porcentaje_total');
            $table->text('comportamiento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comportamiento', function (Blueprint $table) {
            $table->drop('comportamiento');
        });
    }
};
