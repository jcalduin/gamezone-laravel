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
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->softDeletes(); // Esto añade la columna deleted_at [cite: 376]
        });
    }

    public function down(): void
    {
        Schema::table('videojuegos', function (Blueprint $table) {
            $table->dropSoftDeletes(); // Para poder dar marcha atrás si nos equivocamos [cite: 377]
        });
    }
};
