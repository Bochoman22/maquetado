<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class UsuarioController extends Controller
{
    // Mostrar vista de usuarios (gestión)
    public function ver()
    {
        $usuarios = Usuario::all();
        return view('usuario.ver', compact('usuarios'));
    }

    // Insertar usuario (decide redirección según input 'redirect_to')
    public function insertar(Request $request)
    {
        Log::info('POST /insertarusuario', $request->all());

        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apepaterno' => 'required|string|max:100',
            'apematerno' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'contrasena' => 'required|string|min:6|max:12',
            'id_rol' => 'required|integer'
        ], [
            'correo.unique' => 'Correo ya registrado',
            'contrasena.min' => 'La contraseña debe tener al menos 6 caracteres',
            'contrasena.max' => 'La contraseña no debe exceder 12 caracteres'
        ]);

        $usuario = new Usuario();
        $usuario->nombre = $validated['nombre'];
        $usuario->apepaterno = $validated['apepaterno'];
        $usuario->apematerno = $validated['apematerno'];
        $usuario->correo = $validated['correo'];
        $usuario->contrasena = Hash::make($validated['contrasena']);
        $usuario->id_rol = $validated['id_rol'];
        $usuario->fecha = now();
        $usuario->estado = 'Activo';

        Log::info('Usuario preparado para guardar', $usuario->toArray());

        try {
            $saved = $usuario->save();

            if (! $saved) {
                Log::error('Usuario::save() devolvió false', ['usuario' => $usuario->toArray()]);
                return back()->withInput()->with('error', 'No se pudo guardar el usuario. Revisa los logs.');
            }
        } catch (QueryException $qe) {
            $code = $qe->errorInfo[1] ?? null;
            Log::error('QueryException al crear usuario', ['code' => $code, 'message' => $qe->getMessage()]);
            if ($code == 1062) {
                return back()->withInput()->with('error', 'Correo ya registrado (constraint unique).');
            }
            return back()->withInput()->with('error', 'Error en la base de datos: ' . $qe->getMessage());
        } catch (\Exception $e) {
            Log::error('Exception al crear usuario', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withInput()->with('error', 'Ocurrió un error: ' . $e->getMessage());
        }

        Log::info('Usuario guardado correctamente', ['id' => $usuario->id, 'correo' => $usuario->correo]);

        // Decide a dónde redirigir según el campo oculto 'redirect_to'
        $redirectTo = $request->input('redirect_to', 'usuario.ver'); // por defecto lista de usuarios

        // Mapa seguro de valores permitidos -> nombre de ruta
        $map = [
            'login' => 'login',            // route('login')
            'index' => 'inicio.pagina',    // ajustar si tu ruta index tiene otro nombre
            'usuarios' => 'usuario.ver',   // alias
            'usuario.ver' => 'usuario.ver'
        ];

        $routeName = $map[$redirectTo] ?? $redirectTo; // si no está en map, intenta usar el valor enviado

        return redirect()->route($routeName)->with('success', 'Usuario registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function editar($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuarios = Usuario::all();
        return view('usuario.editar', compact('usuario', 'usuarios'));
    }

    // Actualizar usuario
    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apepaterno' => 'required|string|max:100',
            'apematerno' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:usuarios,correo,' . $id,
            'id_rol' => 'required|integer',
            'estado' => 'required|in:Activo,Inactivo,Egresado'
        ]);

        $usuario = Usuario::findOrFail($id);
        $usuario->nombre = $request->nombre;
        $usuario->apepaterno = $request->apepaterno;
        $usuario->apematerno = $request->apematerno;
        $usuario->correo = $request->correo;
        $usuario->id_rol = $request->id_rol;
        $usuario->estado = $request->estado;

        if ($request->filled('contrasena')) {
            $usuario->contrasena = Hash::make($request->contrasena);
        }

        $usuario->save();

        return redirect()->route('usuario.ver')->with('success', 'Usuario actualizado exitosamente');
    }

    // Eliminar usuario
    public function eliminar($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuario.ver')->with('success', 'Usuario eliminado exitosamente');
    }
}
