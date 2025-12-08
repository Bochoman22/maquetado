<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnlaceRecurso extends Model
{
    protected $table = 'enlaces_recursos';
    protected $primaryKey = 'id_enlace';
    public $timestamps = false;

    protected $fillable = [
        'tipo_recurso','id_recurso','tipo_enlace','titulo_enlace','url','descripcion','fecha_creacion'
    ];
}
