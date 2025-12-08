<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CrearController extends Controller
{
    public function examen() {
        return view('crear.crearexamen');
    }

    public function tarea() {
        return view('crear.creartarea');
    }

    public function trabajo() {
        return view('crear.creartrabajo');
    }
}
