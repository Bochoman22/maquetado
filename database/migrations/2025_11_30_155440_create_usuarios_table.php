<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Añadimos timestamps nullable para evitar problemas con inserts previos
            if (! Schema::hasColumn('usuarios', 'created_at') && ! Schema::hasColumn('usuarios', 'updated_at')) {
                $table->timestamp('created_at')->nullable()->after('estado');
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (Schema::hasColumn('usuarios', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('usuarios', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
