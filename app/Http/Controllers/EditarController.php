<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EditarController extends Controller
{
    public function examen() {
        return view('editar.editarexamen');
    }

    public function tarea() {
        return view('editar.editartarea');
    }

    public function trabajo() {
        return view('editar.editartrabajo');
    }
}
