<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crear Examen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body{ background:#eef3fa; }
    .card-custom{ background:#fff; border-radius:15px; padding:30px; box-shadow:0 4px 12px rgba(0,0,0,0.08);}
    .title-header{ background:#0d6efd; color:#fff; padding:14px; border-radius:10px; text-align:center; margin-bottom:20px; font-weight:700; }
  </style>
</head>
<body>
  @include('partials.theme-toggle')
<nav class="navbar topbar">
  <div class="container">
    <a class="navbar-brand text-white" href="{{ url('/index') }}"><i class="bi bi-journal-text"></i> SISTEMA ESCOLAR</a>
  </div>
</nav>

<div class="container mt-5 mb-5">
  <div class="title-header">Crear Nuevo Examen</div>

  <div class="card-custom">
    @if ($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('examenes.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-bold">Título</label>
        <input type="text" name="titulo" class="form-control" required value="{{ old('titulo') }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion') }}</textarea>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label fw-bold">Profesor</label>
          <select name="id_usuario" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($usuarios as $u)
              <option value="{{ $u->id }}" {{ old('id_usuario') == $u->id ? 'selected' : '' }}>{{ $u->nombre }} {{ $u->apepaterno ?? '' }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-bold">Grupo</label>
          <select name="id_grupo" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($grupos as $g)
              <option value="{{ $g->id_grupo }}" {{ old('id_grupo') == $g->id_grupo ? 'selected' : '' }}>{{ $g->nombre_grupo }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Fecha de entrega</label>
        <input type="datetime-local" name="fecha_entrega" class="form-control" value="{{ old('fecha_entrega') }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Puntaje máximo</label>
        <input type="number" step="0.01" name="puntaje_maximo" class="form-control" value="{{ old('puntaje_maximo', '10.00') }}">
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
          <div class="col-md-4"><input type="text" name="enlaces[0][titulo]" class="form-control" placeholder="Título del enlace"></div>
          <div class="col-md-5"><input type="url" name="enlaces[0][url]" class="form-control" placeholder="https://..."></div>
          <div class="col-md-3"><select name="enlaces[0][tipo_enlace]" class="form-select"><option>Documento</option><option>Video</option><option>Formulario</option><option>Otro</option></select></div>
        </div>
      </div>

      <button type="button" class="btn btn-link text-primary mb-3" id="agregar-enlace">+ Agregar otro enlace</button>

      <div class="d-flex justify-content-end">
        <a href="{{ route('examenes.index') }}" class="btn btn-secondary me-3">Cancelar</a>
        <button class="btn btn-primary">Crear Examen</button>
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
  row.className = 'row enlace-row mb-2';
  row.innerHTML = `<div class="col-md-4"><input type="text" name="enlaces[${indexEnlace}][titulo]" class="form-control" placeholder="Título del enlace"></div>
                   <div class="col-md-5"><input type="url" name="enlaces[${indexEnlace}][url]" class="form-control" placeholder="https://..."></div>
                   <div class="col-md-3"><select name="enlaces[${indexEnlace}][tipo_enlace]" class="form-select"><option>Documento</option><option>Video</option><option>Formulario</option><option>Otro</option></select></div>`;
  wrapper.appendChild(row);
  indexEnlace++;
});
</script>
</body>
</html>
