<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crear Tarea</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
      body {
          background: #eef3fa;
      }

      .card-custom {
          background: #ffffff;
          border-radius: 15px;
          box-shadow: 0 4px 12px rgba(0,0,0,0.1);
          padding: 30px;
      }

      .title-header {
          background: #0d6efd;
          padding: 18px;
          color: white;
          border-radius: 10px;
          margin-bottom: 25px;
          text-align: center;
          font-weight: bold;
          box-shadow: 0 3px 10px rgba(0,0,0,0.15);
      }

      input, textarea, select {
          border-radius: 10px !important;
      }

      .btn-azul {
          background-color: #0d6efd;
          color: white;
          border-radius: 10px;
          font-size: 16px;
          padding: 10px;
      }

      .btn-azul:hover {
          background-color: #0b5ed7;
          color: #fff;
      }

      .btn-cancelar {
          border-radius: 10px;
          padding: 10px;
          background: #6c757d;
          color: white;
      }

      .btn-cancelar:hover {
          background: #5c636a;
      }
  </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/index') }}">
      <i class="bi bi-journal-text"></i> Sistema Escolar
    </a>

    <div class="d-flex">
      <!-- BOTÓN SALIR a la página principal -->
      <a href="{{ url('/index') }}" class="btn btn-light ms-2">
        <i class="bi bi-house-door-fill"></i> Inicio
      </a>
    </div>

  </div>
</nav>

<div class="container mt-5 mb-5">
  
  <div class="title-header">Crear Nueva Tarea</div>

  <div class="card-custom">

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('tareas.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-bold">Título</label>
        <input type="text" name="titulo" class="form-control" required placeholder="Ej. Actividad de Caligrafía" value="{{ old('titulo') }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="4" placeholder="Instrucciones de la tarea...">{{ old('descripcion') }}</textarea>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label fw-bold">Profesor</label>
          <select name="id_usuario" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($usuarios as $u)
              <option value="{{ $u->id }}">{{ $u->nombre }} {{ $u->apepaterno }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-bold">Grupo</label>
          <select name="id_grupo" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($grupos as $g)
              <option value="{{ $g->id_grupo }}">{{ $g->nombre_grupo }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Fecha y hora de entrega</label>
        <input type="datetime-local" name="fecha_entrega" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Puntaje máximo</label>
        <input type="number" step="0.01" name="puntaje_maximo" class="form-control" value="10.00">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Subir archivos</label>
        <input type="file" name="archivos[]" class="form-control" multiple>
        <small class="text-muted">PDF, imágenes, DOCX, ZIP – Máx 10MB por archivo</small>
      </div>

      <hr>

      <h5 class="fw-bold text-primary">Enlaces (opcional)</h5>
      <div id="enlaces-wrapper">
        <div class="row enlace-row mb-2">
          <div class="col-md-4">
            <input type="text" name="enlaces[0][titulo]" class="form-control" placeholder="Título del enlace">
          </div>
          <div class="col-md-5">
            <input type="url" name="enlaces[0][url]" class="form-control" placeholder="https://...">
          </div>
          <div class="col-md-3">
            <select name="enlaces[0][tipo_enlace]" class="form-select">
              <option value="Documento">Documento</option>
              <option value="Video">Video</option>
              <option value="Formulario">Formulario</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
        </div>
      </div>

      <button type="button" class="btn btn-link text-primary mb-3" id="agregar-enlace">
        + Agregar otro enlace
      </button>

      <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('tareas.index') }}" class="btn btn-cancelar me-3">
          <i class="bi bi-x-circle"></i> Cancelar
        </a>

        <button type="submit" class="btn btn-azul">
          <i class="bi bi-check-circle"></i> Crear Tarea
        </button>
      </div>

    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let indexEnlace = 1;
document.getElementById('agregar-enlace').addEventListener('click', () => {
    const wrapper = document.getElementById('enlaces-wrapper');
    const row = document.createElement('div');
    row.classList.add('row', 'enlace-row', 'mb-2');
    row.innerHTML = `
        <div class="col-md-4">
            <input type="text" name="enlaces[${indexEnlace}][titulo]" class="form-control" placeholder="Título del enlace">
        </div>
        <div class="col-md-5">
            <input type="url" name="enlaces[${indexEnlace}][url]" class="form-control" placeholder="https://...">
        </div>
        <div class="col-md-3">
            <select name="enlaces[${indexEnlace}][tipo_enlace]" class="form-select">
                <option value="Documento">Documento</option>
                <option value="Video">Video</option>
                <option value="Formulario">Formulario</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
    `;
    wrapper.appendChild(row);
    indexEnlace++;
});
</script>

{{-- Incluir el botón flotante y su script UNA sola vez antes del cierre de body --}}
@include('partials.theme-toggle')

</body>
</html>
