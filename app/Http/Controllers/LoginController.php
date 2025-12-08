<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $user = Usuario::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'El correo no existe'
            ]);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Contraseña incorrecta'
            ]);
        }

        if ($user->estado != 'Activo') {
            return response()->json([
                'status' => 'error',
                'message' => 'Tu cuenta está inactiva'
            ]);
        }

        // Guardar sesión
        Session::put('usuario_id', $user->id);
        Session::put('usuario_nombre', $user->nombre);
        Session::put('usuario_rol', $user->rol);

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login?timeout=1');
    }
}
