<?php

use App\Models\JugadorHabilidad;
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
            $table->bigInteger('Entrada_izquierda')->after('dorsal');
            $table->bigInteger('Entrada_derecha')->after('Entrada_izquierda');
            $table->bigInteger('Tiro_en_estatico')->after('Entrada_derecha');
            $table->bigInteger('Manejo')->after('Tiro_en_estatico');
            $table->bigInteger('Fisico')->after('Manejo');
            $table->bigInteger('Pase')->after('Fisico');
            $table->bigInteger('Toma_desicion')->after('Pase');
            $table->bigInteger('Defensa')->after('Toma_desicion');
            $table->decimal('Nota_Media', 4, 2)->nullable()->after('Defensa');
        });

        // Actualiza los registros existentes para calcular y almacenar la nota media
        JugadorHabilidad::all()->each(function ($jugadorHabilidad) {
            $notaMedia = ($jugadorHabilidad->Entrada_izquierda + $jugadorHabilidad->Entrada_derecha +
                          $jugadorHabilidad->Tiro_en_estatico + $jugadorHabilidad->Manejo +
                          $jugadorHabilidad->Fisico + $jugadorHabilidad->Pase +
                          $jugadorHabilidad->Toma_desicion + $jugadorHabilidad->Defensa) / 8;

            $jugadorHabilidad->update(['Nota_Media' => $notaMedia]);
        });
    }

    public function down(): void
    {
        Schema::table('jugador_habilidads', function (Blueprint $table) {
            $table->dropColumn('Nota_Media');
        });
    }
};
