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
        Schema::create('users_players', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jugadorId')->nullable();
            $table->foreign('jugadorId')->references('id')->on('jugadors');
            $table->unsignedBigInteger('userId')->nullable();
            $table->foreign('userId')->references('id')->on('users');
            $table->unsignedBigInteger('equipoId')->nullable();
            $table->foreign('equipoId')->references('id')->on('equipos');
            $table->string('rolParental')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_players');
    }
};
