<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Revisar entrega de examen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background:#f5f5f5; }
    .card-custom {
      background:#fff;
      border-radius:12px;
      box-shadow:0 4px 12px rgba(0,0,0,0.08);
      padding:24px;
    }
    .header-bar {
      background:#0b63ff;
      color:#fff;
      padding:16px 20px;
      border-radius:12px;
      margin-bottom:20px;
      font-weight:700;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    .badge-estado {
      font-size:0.85rem;
    }
  </style>
</head>
<body>
  @include('partials.theme-toggle')

<div class="container mt-4 mb-5">

  <div class="header-bar">
    <div>
      Revisar entrega - {{ $entrega->titulo_examen }}
    </div>
    <div>
      <span class="badge bg-light text-dark badge-estado">
        Estado: {{ $entrega->estado_entrega }}
      </span>
    </div>
  </div>

  <div class="card-custom">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="mb-3">
      <strong>Alumno:</strong>
      {{ $entrega->nombre_alumno }} {{ $entrega->apepaterno }} {{ $entrega->apematerno }}
    </div>

    <div class="mb-3">
      <strong>Fecha entrega:</strong>
      {{ $entrega->fecha_entrega ?? '—' }}
    </div>

    <form action="{{ route('examenes.entregas.update', $entrega->id_entrega_examen) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label fw-bold">Respuesta del alumno</label>
        <textarea name="respuesta_texto" rows="6" class="form-control">{{ old('respuesta_texto', $entrega->respuesta_texto) }}</textarea>
      </div>

      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label fw-bold">Calificación</label>
          <input
            type="number"
            name="calificacion"
            step="0.01"
            min="0"
            max="10"
            class="form-control"
            value="{{ old('calificacion', $entrega->calificacion) }}"
          >
          <small class="text-muted">Rango sugerido: 0 a 10</small>
        </div>

        <div class="col-md-8">
          <label class="form-label fw-bold">Retroalimentación</label>
          <textarea name="retroalimentacion" rows="3" class="form-control">{{ old('retroalimentacion', $entrega->retroalimentacion) }}</textarea>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('examenes.entregas', $entrega->id_examen) }}" class="btn btn-secondary me-2">
          Regresar a entregas
        </a>
        <button type="submit" class="btn btn-primary">
          Guardar cambios y calificar
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
