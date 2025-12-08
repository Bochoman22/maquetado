<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CorreoController extends Controller
{
    public function enviar() {
        return view('correos.enviar_correo');
    }

    public function recuperar() {
        return view('correos.recuperar');
    }

    public function reset() {
        return view('correos.reset_password');
    }

    public function restablecer() {
        return view('correos.restablecer');
    }

    public function verificar() {
        return view('correos.verificar_sesion');
    }
}
