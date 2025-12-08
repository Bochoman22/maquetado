@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">
  <div class="title-header">Editar Ejercicio</div>
  <div class="card-custom">
    @if ($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('ejercicios.actualizar', $ejercicio->id_ejercicio) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label fw-bold">Título</label>
        <input type="text" name="titulo" class="form-control" required value="{{ old('titulo',$ejercicio->titulo) }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion',$ejercicio->descripcion) }}</textarea>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label fw-bold">Profesor</label>
          <select name="id_usuario" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($usuarios as $u)
              <option value="{{ $u->id }}" {{ (old('id_usuario',$ejercicio->id_usuario) == $u->id) ? 'selected' : '' }}>
                {{ $u->nombre }} {{ $u->apepaterno }} {{ $u->apematerno }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-bold">Tipo</label>
          <select name="tipo" class="form-select">
            <option value="">--</option>
            <option value="Caligrafia" {{ (old('tipo',$ejercicio->tipo)=='Caligrafia') ? 'selected' : '' }}>Caligrafia</option>
            <option value="Ortografia" {{ (old('tipo',$ejercicio->tipo)=='Ortografia') ? 'selected' : '' }}>Ortografia</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-bold">Grupo</label>
          <select name="id_grupo" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($grupos as $g)
              <option value="{{ $g->id_grupo }}" {{ (old('id_grupo',$ejercicio->id_grupo) == $g->id_grupo) ? 'selected' : '' }}>
                {{ $g->nombre_grupo }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Fecha y hora de entrega</label>
        <input type="datetime-local" name="fecha_entrega" class="form-control" required
               value="{{ old('fecha_entrega', \Carbon\Carbon::parse($ejercicio->fecha_entrega)->format('Y-m-d\TH:i')) }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Puntaje máximo</label>
        <input type="number" step="0.01" name="puntaje_maximo" class="form-control" value="{{ old('puntaje_maximo',$ejercicio->puntaje_maximo) }}">
      </div>

      <hr>

      <h5 class="fw-bold text-primary">Archivos actuales</h5>
      @if($archivos->count())
        <ul class="list-group mb-3">
          @foreach($archivos as $a)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <a href="{{ Storage::url(str_replace('public/','',$a->ruta_archivo)) }}" target="_blank">{{ $a->nombre_archivo }}</a>
                <br><small class="text-muted">{{ number_format($a->tamano_bytes/1024,2) }} KB</small>
              </div>
              <div>
                <input type="checkbox" name="archivos_borrar[]" value="{{ $a->id_archivo }}"> Eliminar
              </div>
            </li>
          @endforeach
        </ul>
      @else
        <p class="text-muted">No hay archivos adjuntos.</p>
      @endif

      <div class="mb-3">
        <label class="form-label fw-bold">Agregar archivos</label>
        <input type="file" name="archivos[]" class="form-control" multiple>
      </div>

      <hr>

      <h5 class="fw-bold text-primary">Enlaces</h5>

      @if($enlaces->count())
        @foreach($enlaces as $en)
          <div class="row mb-2">
            <input type="hidden" name="enlaces_existentes[{{ $en->id_enlace }}][id]" value="{{ $en->id_enlace }}">
            <div class="col-md-4"><input type="text" class="form-control" name="enlaces_existentes[{{ $en->id_enlace }}][titulo]" value="{{ $en->titulo_enlace }}"></div>
            <div class="col-md-5"><input type="url" class="form-control" name="enlaces_existentes[{{ $en->id_enlace }}][url]" value="{{ $en->url }}"></div>
            <div class="col-md-2">
              <select class="form-select" name="enlaces_existentes[{{ $en->id_enlace }}][tipo_enlace]">
                <option {{ $en->tipo_enlace=='Documento'?'selected':'' }}>Documento</option>
                <option {{ $en->tipo_enlace=='Video'?'selected':'' }}>Video</option>
                <option {{ $en->tipo_enlace=='Formulario'?'selected':'' }}>Formulario</option>
                <option {{ $en->tipo_enlace=='Otro'?'selected':'' }}>Otro</option>
              </select>
            </div>
            <div class="col-md-1">
              <input type="checkbox" name="enlaces_borrar[]" value="{{ $en->id_enlace }}"> Borrar
            </div>
          </div>
        @endforeach
      @endif

      <div id="enlaces-nuevos-wrapper"></div>
      <button type="button" class="btn btn-link text-primary mb-3" id="agregar-enlace">+ Agregar otro enlace</button>

      <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('ejercicios.index') }}" class="btn btn-cancelar me-3">Cancelar</a>
        <button type="submit" class="btn btn-azul">Guardar cambios</button>
      </div>
    </form>

  </div>
</div>

<script>
let indexNew = 0;
document.getElementById('agregar-enlace').addEventListener('click', () => {
    const wrapper = document.getElementById('enlaces-nuevos-wrapper');
    const row = document.createElement('div');
    row.classList.add('row','mb-2');
    row.innerHTML = `
      <div class="col-md-4"><input type="text" name="enlaces[${indexNew}][titulo]" class="form-control" placeholder="Título"></div>
      <div class="col-md-5"><input type="url" name="enlaces[${indexNew}][url]" class="form-control" placeholder="https://..."></div>
      <div class="col-md-3">
        <select name="enlaces[${indexNew}][tipo_enlace]" class="form-select">
          <option value="Documento">Documento</option>
          <option value="Video">Video</option>
          <option value="Formulario">Formulario</option>
          <option value="Otro">Otro</option>
        </select>
      </div>
    `;
    wrapper.appendChild(row);
    indexNew++;
});
</script>
@endsection
