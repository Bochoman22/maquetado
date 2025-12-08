<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('examen', function (Blueprint $table) {
            if (!Schema::hasColumn('examen', 'fecha_asignacion')) {
                $table->dateTime('fecha_asignacion')->nullable()->after('id_grupo');
            }

            if (!Schema::hasColumn('examen', 'fecha_entrega')) {
                $table->dateTime('fecha_entrega')->nullable()->after('fecha_asignacion');
            }
        });
    }

    public function down()
    {
        Schema::table('examen', function (Blueprint $table) {
            if (Schema::hasColumn('examen', 'fecha_entrega')) {
                $table->dropColumn('fecha_entrega');
            }

            if (Schema::hasColumn('examen', 'fecha_asignacion')) {
                $table->dropColumn('fecha_asignacion');
            }
        });
    }
};
