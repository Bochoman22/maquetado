<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ResetPasswordController extends Controller
{
    /**
     * Mostrar el formulario de restablecimiento.
     */
    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        // Validación básica para evitar 500 por falta de parámetros
        if (! $token || ! $email) {
            return response()->view('auth.reset-password', [
                'token' => null,
                'email' => $email,
                'error' => 'Enlace inválido o incompleto. Solicita otro restablecimiento.'
            ], 400);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email
        ]);
    }

    /**
     * Procesar el restablecimiento.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                // redirige con éxito
                return redirect()->route('login')->with('status', __($status));
            }

            // token inválido, expirado, etc.
            return back()->withErrors(['email' => __($status)])->withInput();

        } catch (\Throwable $e) {
            // Log detallado para evitar HTTP 500 silenciosos y ayudar a depurar
            Log::error('Error al restablecer contraseña: ' . $e->getMessage(), [
                'exception' => $e,
                'email' => $request->input('email'),
            ]);

            // Respuesta amigable
            return back()->withErrors(['general' => 'Ocurrió un error al procesar tu solicitud. Intenta de nuevo.'])->withInput();
        }
    }
}
