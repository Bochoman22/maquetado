<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Usuario;
use App\Mail\ResetPasswordMail;
use Mail;

class PasswordResetController extends Controller
{
    // Formulario para ingresar correo
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // Enviar correo con link
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'correo' => 'required|email'
        ]);

        $correo = $request->correo;

        // Buscar usuario
        $user = Usuario::where('correo', $correo)->first();

        if (!$user) {
            return back()->withErrors(['correo' => 'Este correo no está registrado.']);
        }

        // Generar token
        $token = Str::random(64);

        // Guardar en tabla password_resets
        DB::table('password_resets')->updateOrInsert(
            ['email' => $correo],
            [
                'email' => $correo,
                'token' => Hash::make($token),
                'created_at' => Carbon::now()
            ]
        );

        // URL que usará el usuario para resetear
        $resetUrl = url('/reset-password?token=' . $token . '&email=' . urlencode($correo));

        // Enviar correo con MailTrap
        Mail::to($correo)->send(new ResetPasswordMail($resetUrl));

        return back()->with('status', 'Se ha enviado un enlace a tu correo.');
    }

    // Formulario para escribir nueva contraseña
    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', [
            'token' => $request->token,
            'email' => $request->email
        ]);
    }

    // Guardar contraseña nueva
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        $tokenData = DB::table('password_resets')
                        ->where('email', $request->email)
                        ->first();

        if (!$tokenData || !Hash::check($request->token, $tokenData->token)) {
            return back()->withErrors(['email' => 'El token no es válido o ha expirado.']);
        }

        Usuario::where('correo', $request->email)->update([
            'contrasena' => Hash::make($request->password)
        ]);

        // Borrar token
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect('/login')->with('status', 'Tu contraseña ha sido restablecida correctamente.');
    }
}
