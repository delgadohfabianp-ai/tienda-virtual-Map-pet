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
        Schema::table('users', function (Blueprint $table) {
            // ⭐️ CÓDIGO A PEGAR AQUÍ ⭐️
            // Añade la columna 'rol' como entero (integer), con valor por defecto 2, después de 'password'.
            $table->integer('rol')->default(2)->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ⭐️ CÓDIGO A PEGAR AQUÍ ⭐️
            // Elimina la columna 'rol' si se revierte la migración.
            $table->dropColumn('rol');
        });
    }
};
