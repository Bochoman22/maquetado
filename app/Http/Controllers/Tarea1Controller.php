<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;
use App\Models\ArchivoTarea;
use App\Models\User;
use App\Models\Grupo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Tarea1Controller extends Controller
{
    public function edit($id)
    {
        $tarea = Tarea::with('archivos')->findOrFail($id);
        $usuarios = User::orderBy('nombre')->get();
        $grupos = Grupo::orderBy('grado')->orderBy('nombre_grupo')->get();

        return view('tareas.editar_tarea', compact('tarea','usuarios','grupos'));
    }

    public function update(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|integer|exists:usuarios,id',
            'id_grupo' => 'required|integer|exists:grupos,id_grupo',
            'fecha_entrega' => 'nullable|date',
            'puntaje_maximo' => 'nullable|numeric',
            'estado' => 'required|in:Activa,Cerrada',
            'archivo' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpeg,png,zip'
        ]);

        DB::beginTransaction();
        try {
            // Normalizar fecha_entrega si viene con formato local "YYYY-MM-DDTHH:MM"
            if ($validated['fecha_entrega'] ?? null) {
                $fechaEntrega = Carbon::parse($validated['fecha_entrega'])->toDateTimeString();
            } else {
                $fechaEntrega = null;
            }

            $tarea->update([
                'titulo' => $validated['titulo'],
                'descripcion' => $validated['descripcion'] ?? null,
                'id_usuario' => $validated['id_usuario'],
                'id_grupo' => $validated['id_grupo'],
                'fecha_entrega' => $fechaEntrega,
                'puntaje_maximo' => $validated['puntaje_maximo'] ?? $tarea->puntaje_maximo,
                'estado' => $validated['estado'],
            ]);

            // Manejo de archivo: guardar en storage/app/public/tareas y registrar en archivos_tarea
            if ($request->hasFile('archivo') && $request->file('archivo')->isValid()) {
                $file = $request->file('archivo');
                $originalName = $file->getClientOriginalName();
                $mime = $file->getClientMimeType();
                $size = $file->getSize();

                // Guardar en disk 'public' dentro carpeta 'tareas'
                $path = $file->store('public/tareas'); // devuelve 'public/tareas/xxxxx.ext'
                // Generar ruta accesible públicamente: Storage::url => '/storage/tareas/xxxxx.ext'
                $publicPath = Storage::url(str_replace('public/', '', $path));

                ArchivoTarea::create([
                    'id_tarea' => $tarea->id_tarea,
                    'nombre_archivo' => $originalName,
                    'ruta_archivo' => $publicPath,
                    'tipo_archivo' => $mime,
                    'tamano_bytes' => $size,
                    'fecha_subida' => Carbon::now()->toDateTimeString()
                ]);
            }

            DB::commit();
            return redirect()->route('tareas.editar', ['id' => $tarea->id_tarea])
                             ->with('success', 'Tarea actualizada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['db' => 'Error al actualizar: '.$e->getMessage()])->withInput();
        }
    }
}
