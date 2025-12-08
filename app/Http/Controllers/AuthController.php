<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =============================
    //  LOGIN
    // =============================
    public function login(Request $request)
    {
        $correo = $request->input('email');
        $password = $request->input('password');

        $usuario = DB::table('usuarios')->where('correo', $correo)->first();

        if (!$usuario) {
            return response()->json([
                'status' => 'error',
                'message' => 'El correo no está registrado'
            ], 404);
        }

        if (!Hash::check($password, $usuario->contrasena)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Contraseña incorrecta'
            ], 401);
        }

        // Guardar datos esenciales en sesión
        session([
            'id_usuario' => $usuario->id,
            'nombre' => $usuario->nombre,
            'id_rol' => $usuario->id_rol ?? null
        ]);

        // Opcional: regenerar id de sesión para evitar sesión fijada
        $request->session()->regenerate();

        return response()->json([
            'status' => 'success'
        ]);
    }

    // =============================
    //  REGISTRO
    // =============================
    public function registro(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apepaterno' => 'required',
            'apematerno' => 'required',
            'correo' => 'required|email|unique:usuarios,correo',
            'password' => 'required|min:6',
            'id_rol' => 'required'
        ]);

        DB::table('usuarios')->insert([
            'nombre' => $request->nombre,
            'apepaterno' => $request->apepaterno,
            'apematerno' => $request->apematerno,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->password),
            'id_rol' => $request->id_rol,
            'fecha' => now(),
            'estado' => 'Activo'
        ]);

        // Redirigir al registro con mensaje
        return redirect('/registro')->with('success', 'Usuario registrado correctamente');
    }

    // =============================
    //  LOGOUT
    // =============================
    public function logout(Request $request)
    {
        // Si en algún lugar usas Auth::login() u otro guard, también llama a Auth::logout()
        // \Illuminate\Support\Facades\Auth::logout();

        // Invalidar la sesión actual y regenerar el token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Si la petición es AJAX/Fetch, devolver JSON; si no, redirigir
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'success']);
        }

        // Ajusta la redirección si tu ruta de login es diferente
        return redirect('/index');
    }
}
