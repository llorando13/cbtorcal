<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscripciones_navidad', function (Blueprint $table) {
            $table->boolean('pagado_efectivo')->default(false)->after('ingreso');
        });
    }

    public function down(): void
    {
        Schema::table('inscripciones_navidad', function (Blueprint $table) {
            $table->dropColumn('pagado_efectivo');
        });
    }
};
