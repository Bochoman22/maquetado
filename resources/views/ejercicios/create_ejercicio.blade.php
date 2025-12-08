<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Crear Nuevo Trabajo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background: #f5f5f5; }
    .card-custom { background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    .title-header { font-size:26px; font-weight:bold; margin-bottom:20px; color:#0b5ed7; }
    .btn-azul { background:#007bff; color:#fff; border:none; }
    .btn-cancelar { background:#6c757d; color:#fff; border:none; }
    /* Banner azul grande (como la imagen que mostraste) */
    .big-banner {
      background:#0b63ff;
      color:#fff;
      padding:18px 24px;
      border-radius:12px;
      box-shadow: 0 8px 18px rgba(11,99,255,0.12);
      text-align:center;
      font-weight:700;
      font-size:18px;
      margin-bottom:24px;
    }
    /* Responsivo: reducir tamaño en pantallas pequeñas */
    @media (max-width:768px){
      .big-banner{ font-size:16px; padding:14px; border-radius:10px; }
    }
  </style>
</head>
<body>
  @include('partials.theme-toggle')
<div class="container mt-4 mb-5">

  <!-- Banner azul grande centrado -->
  <div class="big-banner mx-auto" style="max-width:1200px;">
    Crear Nuevo Trabajo
  </div>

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

    <!-- Título más pequeño en la tarjeta -->
    <div class="title-header">Detalles del Trabajo</div>

    <form action="{{ route('ejercicios.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-bold">Título</label>
        <input type="text" name="titulo" class="form-control" required placeholder="Ej. Trabajo de Investigación" value="{{ old('titulo') }}">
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
              <option value="{{ $u->id }}" {{ old('id_usuario') == $u->id ? 'selected' : '' }}>
                {{ $u->nombre }} {{ $u->apepaterno ?? '' }} {{ $u->apematerno ?? '' }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-bold">Tipo</label>
          <select name="tipo" class="form-select">
            <option value="">--</option>
            <option value="Caligrafia" {{ old('tipo') == 'Caligrafia' ? 'selected' : '' }}>Caligrafía</option>
            <option value="Ortografia" {{ old('tipo') == 'Ortografia' ? 'selected' : '' }}>Ortografía</option>
            <option value="Investigacion" {{ old('tipo') == 'Investigacion' ? 'selected' : '' }}>Investigación</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-bold">Grupo</label>
          <select name="id_grupo" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach($grupos as $g)
              <option value="{{ $g->id_grupo }}" {{ old('id_grupo') == $g->id_grupo ? 'selected' : '' }}>
                {{ $g->nombre_grupo }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Fecha y hora de entrega</label>
        <input type="datetime-local" name="fecha_entrega" class="form-control" required value="{{ old('fecha_entrega') }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Puntaje máximo</label>
        <input type="number" step="0.01" name="puntaje_maximo" class="form-control" value="{{ old('puntaje_maximo','10.00') }}">
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Subir archivos (opcional)</label>
        <input type="file" name="archivos[]" class="form-control" multiple>
        <small class="text-muted">Máx 10MB por archivo.</small>
      </div>

      <hr>

      <h5 class="fw-bold text-primary">Enlaces (opcional)</h5>
      <div id="enlaces-wrapper">
        <div class="row enlace-row mb-2">
          <div class="col-md-4"><input type="text" name="enlaces[0][titulo]" class="form-control" placeholder="Título del enlace"></div>
          <div class="col-md-5"><input type="url" name="enlaces[0][url]" class="form-control" placeholder="https://..."></div>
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

      <button type="button" class="btn btn-link text-primary mb-3" id="agregar-enlace">+ Agregar otro enlace</button>

      <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('ejercicios.index') }}" class="btn btn-cancelar me-3">Cancelar</a>
        <button type="submit" class="btn btn-azul">Crear Trabajo</button>
      </div>
    </form>
  </div>
</div>

<script>
let indexEnlace = 1;
document.getElementById('agregar-enlace').addEventListener('click', () => {
    const wrapper = document.getElementById('enlaces-wrapper');
    const row = document.createElement('div');
    row.classList.add('row','enlace-row','mb-2');
    row.innerHTML = `
      <div class="col-md-4"><input type="text" name="enlaces[${indexEnlace}][titulo]" class="form-control" placeholder="Título del enlace"></div>
      <div class="col-md-5"><input type="url" name="enlaces[${indexEnlace}][url]" class="form-control" placeholder="https://..."></div>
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

</body>
</html>
