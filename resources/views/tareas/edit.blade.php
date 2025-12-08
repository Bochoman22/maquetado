@extends('layouts.app')

@section('content')
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Editar tarea</h3>
    <a href="{{ route('tareas.index') }}" class="btn btn-outline-secondary">Volver</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('tareas.update', $tarea->id_tarea) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
      <div class="col-md-8">
        <div class="mb-3">
          <label class="form-label">Título</label>
          <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $tarea->titulo) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción</label>
          <textarea name="descripcion" rows="6" class="form-control">{{ old('descripcion', $tarea->descripcion) }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Archivos (subir nuevos)</label>
          <input type="file" name="archivos[]" class="form-control" multiple>
          <div class="form-text">Puedes dejarlo vacío para mantener los archivos existentes.</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Enlaces</label>
          <div id="enlaces-list">
            @if($enlaces && $enlaces->count())
              @foreach($enlaces as $i => $e)
                <div class="input-group mb-2 enlace-row">
                  <input type="text" name="enlaces[{{ $i }}][titulo]" class="form-control" placeholder="Título" value="{{ $e->titulo_enlace }}">
                  <input type="url" name="enlaces[{{ $i }}][url]" class="form-control" placeholder="https://..." value="{{ $e->url }}">
                  <button type="button" class="btn btn-outline-danger btn-remove-enlace" title="Eliminar enlace"><i class="bi bi-trash"></i></button>
                </div>
              @endforeach
            @endif
          </div>

          <button type="button" id="btn-add-enlace" class="btn btn-sm btn-outline-primary mt-2"><i class="bi bi-plus"></i> Agregar enlace</button>
        </div>

        <div class="mt-4">
          <button class="btn btn-primary">Guardar cambios</button>
          <a href="{{ route('tareas.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h6>Metadatos</h6>

            <div class="mb-3">
              <label class="form-label">Grupo</label>
              <select name="id_grupo" class="form-select">
                <option value="">-- Sin grupo --</option>
                @foreach($grupos as $g)
                  <option value="{{ $g->id_grupo }}" @if(old('id_grupo', $tarea->id_grupo)==$g->id_grupo) selected @endif>{{ $g->nombre_grupo }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Creador</label>
              <select name="id_usuario" class="form-select" required>
                @foreach($usuarios as $u)
                  <option value="{{ $u->id }}" @if(old('id_usuario', $tarea->id_usuario)==$u->id) selected @endif>{{ $u->nombre }} {{ $u->apepaterno }} {{ $u->apematerno }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Fecha de entrega</label>
              <input type="datetime-local" name="fecha_entrega" class="form-control" value="{{ old('fecha_entrega', optional(
              \Carbon\Carbon::parse($tarea->fecha_entrega))->format('Y-m-d\TH:i')) }}">
            </div>

            <div class="mb-3">
              <label class="form-label">Puntaje máximo</label>
              <input type="number" step="0.01" name="puntaje_maximo" class="form-control" value="{{ old('puntaje_maximo', $tarea->puntaje_maximo) }}">
            </div>

            <div class="mb-3">
              <label class="form-label">Estado</label>
              <select name="estado" class="form-select">
                <option value="Activa" @if(old('estado', $tarea->estado)=='Activa') selected @endif>Activa</option>
                <option value="Cerrada" @if(old('estado', $tarea->estado)=='Cerrada') selected @endif>Cerrada</option>
              </select>
            </div>
          </div>
        </div>

        <div class="mt-3">
          <h6>Archivos existentes</h6>
          @if($archivos && $archivos->count())
            <div class="list-group">
              @foreach($archivos as $a)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-semibold">{{ $a->nombre_archivo }}</div>
                    <div class="small-muted">Subido: {{ \Carbon\Carbon::parse($a->fecha_subida)->format('d/m/Y H:i') }}</div>
                  </div>

                  <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('tareas.archivo', [$tarea->id_tarea, $a->id_archivo]) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Abrir"><i class="bi bi-box-arrow-up-right"></i></a>

                    {{-- Form para eliminar archivo individual (necesita ruta y controlador) --}}
                    <form action="{{ route('tareas.archivo.destroy', [$tarea->id_tarea, $a->id_archivo]) }}" method="POST" onsubmit="return confirm('Eliminar archivo?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="no-files small-muted">Sin archivos</div>
          @endif
        </div>
      </div>
    </div>
  </form>
</div>

@section('scripts')
<script>
  // Agregar enlaces dinámicamente
  (function(){
    const list = document.getElementById('enlaces-list');
    const btn = document.getElementById('btn-add-enlace');

    function makeRow(index='', titulo='', url=''){
      const wrapper = document.createElement('div');
      wrapper.className = 'input-group mb-2 enlace-row';

      wrapper.innerHTML = `
        <input type="text" name="enlaces[${index}][titulo]" class="form-control" placeholder="Título" value="${titulo}">
        <input type="url" name="enlaces[${index}][url]" class="form-control" placeholder="https://..." value="${url}">
        <button type="button" class="btn btn-outline-danger btn-remove-enlace" title="Eliminar enlace"><i class="bi bi-trash"></i></button>
      `;

      wrapper.querySelector('.btn-remove-enlace').addEventListener('click', () => wrapper.remove());
      return wrapper;
    }

    btn.addEventListener('click', function(){
      const idx = document.querySelectorAll('.enlace-row').length;
      list.appendChild(makeRow(idx));
    });

    document.querySelectorAll('.btn-remove-enlace').forEach(b => b.addEventListener('click', function(){
      this.closest('.enlace-row').remove();
    }));
  })();
</script>
@endsection

@endsection
