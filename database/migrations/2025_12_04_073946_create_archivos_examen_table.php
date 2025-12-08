<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivosExamenTable extends Migration
{
    public function up()
    {
        Schema::create('archivos_examen', function (Blueprint $table) {
            $table->bigIncrements('id_archivo');
            $table->unsignedBigInteger('id_examen')->index();
            $table->string('nombre_archivo');
            $table->string('ruta_archivo'); // ruta en storage (ej: examenes/archivo.pdf)
            $table->string('tipo_archivo')->nullable();
            $table->unsignedBigInteger('tamano_bytes')->nullable();
            $table->dateTime('fecha_subida')->nullable();
            $table->foreign('id_examen')->references('id_examen')->on('examenes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('archivos_examen');
    }
}
