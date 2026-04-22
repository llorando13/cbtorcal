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
        // database/migrations/xxxx_add_extra_fields_to_jugadors_table.php
        Schema::table('jugadors', function (Blueprint $table) {
            $table->string('dni')->nullable();
            $table->boolean('camisetaLocal')->default(false);
            $table->boolean('camisetaVisitante')->default(false);
            $table->boolean('cubre')->default(false);
            $table->boolean('pantalon')->default(false);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jugadors', function (Blueprint $table) {
            //
        });
    }
};
