@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
          
        </div>

        <div class="card-body">

            {{-- Datos del examen --}}
            <div class="mb-4">
                <h5 class="fw-bold text-primary">{{ $examen->titulo }}</h5>
                <p>{{ $examen->descripcion }}</p>
                <p><strong>Grupo:</strong> {{ $examen->grupo->nombre_grupo }}</p>
                <p><strong>Puntaje máximo:</strong> {{ $examen->puntaje_maximo }}</p>
            </div>

           
                @csrf
                @method('PUT')

                {{-- Respuesta del alumno --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Respuesta del alumno</label>
                    <textarea name="respuesta_texto" class="form-control" rows="6">{{ old('respuesta_texto', $entrega->respuesta_texto) }}</textarea>
                </div>

                {{-- Archivos entregados --}}
                @if($entrega->archivos->count() > 0)
                <div class="mb-4">
                    <label class="form-label fw-bold">Archivos entregados</label>
                    <ul class="list-group">
                        @foreach($entrega->archivos as $archivo)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $archivo->nombre_archivo }}

                                <a href="{{ asset('storage/' . $archivo->ruta_archivo) }}" target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    Ver archivo
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Calificación --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Calificación</label>
                    <input type="number" step="0.01" name="calificacion" class="form-control"
                           value="{{ old('calificacion', $entrega->calificacion) }}"
                           max="{{ $examen->puntaje_maximo }}">
                </div>

                {{-- Retroalimentación --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Retroalimentación</label>
                    <textarea name="retroalimentacion" class="form-control" rows="4">{{ old('retroalimentacion', $entrega->retroalimentacion) }}</textarea>
                </div>

                {{-- Estado de entrega --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Estado</label>
                    <select name="estado_entrega" class="form-select">
                        <option value="Pendiente"      {{ $entrega->estado_entrega == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="En_Progreso"    {{ $entrega->estado_entrega == 'En_Progreso' ? 'selected' : '' }}>En Progreso</option>
                        <option value="Entregada"      {{ $entrega->estado_entrega == 'Entregada' ? 'selected' : '' }}>Entregada</option>
                        <option value="Calificada"     {{ $entrega->estado_entrega == 'Calificada' ? 'selected' : '' }}>Calificada</option>
                    </select>
                </div>

                {{-- Botones --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('examenes.entregas', $examen->id_examen) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Regresar
                    </a>

                    <button class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Guardar cambios
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
