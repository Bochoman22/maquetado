{{-- resources/views/usuario/editar_center.blade.php --}}
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Editar Usuario — SISTEMA</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Bootstrap CSS + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    :root{
      --brand-1: #005BAC;
      --brand-2: #0077D6;
      --muted: #6c757d;
      --footer-grey: #6b6f73;
      --surface: #ffffff;
      --panel-bg: #fbfdff;
    }

    html,body{
      height:100%;
      margin:0;
      font-family: "Segoe UI", Roboto, Arial, sans-serif;
      background: linear-gradient(180deg,#f6f8fa 0%, #ffffff 100%);
      color:#21303a;
    }

    /* Topbar */
    .topbar{
      background: linear-gradient(90deg,var(--brand-1), var(--brand-2));
      color:#fff;
      box-shadow: 0 6px 18px rgba(0,91,187,0.12);
    }
    .topbar .navbar-brand { color:#fff; font-weight:700; }
    .topbar .nav-link { color: rgba(255,255,255,0.92); }
    .topbar .nav-link.active { opacity: .95; }

    /* Center wrapper */
    .center-wrap{
      min-height: calc(100vh - 160px);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:36px 20px;
    }

    /* Horizontal card - wide */
    .user-card {
      width: 100%;
      max-width: 1100px;           /* ancho mayor */
      background: var(--surface);
      border-radius: 14px;
      box-shadow: 0 14px 40px rgba(16,30,40,0.12);
      overflow: hidden;
      border: 1px solid rgba(34,49,63,0.04);
      display: grid;
      grid-template-columns: 1fr 420px;  /* formulario (flexible) + panel derecho fijo */
    }

    /* Card left header (spans both columns visually via top bar) */
    .user-card .card-top {
      grid-column: 1 / -1;
      background: linear-gradient(90deg,var(--brand-1), var(--brand-2));
      color:#fff;
      padding:14px 20px;
      font-weight:700;
      display:flex;
      align-items:center;
      gap:10px;
    }
    .user-card .card-left { padding: 22px; background: var(--panel-bg); }
    .user-card .card-right { padding: 22px; border-left: 1px solid rgba(0,0,0,0.04); background: #fff; }

    /* Input styles */
    .input-group .input-group-text { background: #f4f7fb; border: 1px solid rgba(0,0,0,0.06); border-right:0; border-radius:8px 0 0 8px; min-width:46px; justify-content:center; }
    .input-group .form-control { border: 1px solid rgba(0,0,0,0.06); border-left:0; border-radius:0 8px 8px 0; height:44px; padding:10px 12px; background:#fff; }

    label.form-label { font-weight:700; color:#15303a; margin-bottom:.3rem; }

    .optional-note { font-size:.88rem; color:var(--muted); margin-top:8px; }

    .show-pass-btn { position:absolute; right:12px; top:50%; transform:translateY(-50%); border:none; background:transparent; color:#495057; cursor:pointer; padding:4px; }

    .strength-bar { height:8px; border-radius:8px; background:#eef2f6; margin-top:8px; overflow:hidden; }
    .strength-bar > div { height:100%; width:0%; transition: width .28s ease, background .28s ease; }

    .btn-save { background: linear-gradient(90deg,var(--brand-1), var(--brand-2)); color:#fff; border:none; border-radius:8px; padding:10px 18px; box-shadow:0 10px 18px rgba(0,91,187,0.12); }

    /* Right panel (puedes colocar info / tabla aquí) */
    .panel-title { font-weight:700; margin-bottom:12px; color:#15303a; }
    .panel-body { font-size:.95rem; color:#495057; }

    /* Footer */
    .site-footer { background: #f8f9fa; color: var(--footer-grey); padding:18px 0; text-align:center; font-size:.95rem; border-top:1px solid rgba(0,0,0,0.04); margin-top:28px; }

    /* Responsive: en pantallas pequeñas apilar */
    @media (max-width: 992px) {
      .user-card { grid-template-columns: 1fr; max-width: 720px; }
      .user-card .card-right { border-left: none; border-top: 1px solid rgba(0,0,0,0.04); }
    }
    @media (max-width: 520px) {
      .center-wrap { padding:18px; }
      .user-card { max-width: 100%; border-radius:10px; }
      .user-card .card-top { padding:12px; font-size:.98rem; }
    }
  </style>
</head>
<body>

  <!-- NAV -->
  <nav class="navbar topbar">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('inicio') }}">
        <img src="{{ asset('img/escuela.png') }}" alt="logo" style="height:36px; width:auto; margin-right:10px; border-radius:6px; background:#fff; padding:4px;">
        <span>SISTEMA</span>
      </a>

      <ul class="nav ms-auto d-none d-md-flex">
        <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}"><i class="bi bi-house-door-fill"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('usuario.ver') }}"><i class="bi bi-people-fill"></i> Usuarios</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('respaldo') }}"><i class="bi bi-cloud-arrow-up-fill"></i> Respaldo</a></li>
      </ul>
    </div>
  </nav>

  <!-- MAIN centered -->
  <main class="center-wrap">
    <div class="user-card" role="region" aria-label="Editar usuario tarjeta horizontal">

      <!-- Top bar spanning full width -->
      <div class="card-top">
        <i class="bi bi-pencil-square" style="font-size:1.05rem;"></i>
        Editar Usuario
      </div>

      <!-- LEFT: form -->
      <div class="card-left">
        @if($errors->any())
          <div class="alert alert-danger py-2">
            <ul class="mb-0 small">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
          </div>
        @endif

        <form id="usuarioEditForm" action="{{ route('usuario.actualizar', $usuario->id) }}" method="POST" novalidate>
          @csrf
          @method('PUT')

          <div class="row g-3">
            <!-- Nombre -->
            <div class="col-12">
              <label class="form-label">Nombre</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}" required>
              </div>
            </div>

            <!-- Apellidos -->
            <div class="col-md-6">
              <label class="form-label">Apellido Paterno</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-lines-fill"></i></span>
                <input type="text" name="apepaterno" class="form-control" value="{{ old('apepaterno', $usuario->apepaterno) }}" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Apellido Materno</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-lines-fill"></i></span>
                <input type="text" name="apematerno" class="form-control" value="{{ old('apematerno', $usuario->apematerno) }}" required>
              </div>
            </div>

            <!-- Correo -->
            <div class="col-12">
              <label class="form-label">Correo</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                <input type="email" name="correo" class="form-control" value="{{ old('correo', $usuario->correo) }}" required>
              </div>
            </div>

            <!-- Contraseña -->
            <div class="col-12 position-relative">
              <label class="form-label">Contraseña</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="contrasena" id="contrasena" class="form-control" placeholder="Déjalo vacío si no deseas cambiarla" autocomplete="new-password">
              </div>

              <button type="button" class="show-pass-btn" aria-label="Mostrar contraseña" onclick="togglePass()">
                <i id="eyeIcon" class="bi bi-eye-slash-fill" style="font-size:1.05rem;"></i>
              </button>

              <div class="optional-note">Requisitos: 6-12 caracteres, al menos <strong>mayúscula</strong>, <strong>número</strong> y <strong>símbolo</strong>.</div>
              <div class="strength-bar"><div id="strengthFill"></div></div>
              <div id="strengthText" class="small mt-1" style="font-weight:700;"></div>
            </div>

            <!-- Rol / Estado -->
            <div class="col-md-6">
              <label class="form-label">Rol</label>
              <select name="id_rol" class="form-select">
                <option value="1" {{ $usuario->id_rol == 1 ? 'selected' : '' }}>Administrador</option>
                <option value="2" {{ $usuario->id_rol == 2 ? 'selected' : '' }}>Profesor</option>
                <option value="3" {{ $usuario->id_rol == 3 ? 'selected' : '' }}>Alumno</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Estado</label>
              <select name="estado" class="form-select">
                <option value="Activo" {{ $usuario->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Inactivo" {{ $usuario->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
              </select>
            </div>

            <!-- Buttons -->
            <div class="col-12 d-flex gap-2 mt-2">
              <button id="btnSave" type="button" class="btn btn-save flex-grow-1"><i class="bi bi-save me-1"></i> Guardar Información</button>
              <a href="{{ route('usuario.ver') }}" class="btn btn-outline-secondary" style="border-radius:8px;">Cancelar</a>
            </div>

            <input type="hidden" name="redirect_to" value="{{ route('usuario.ver') }}">
          </div>
        </form>
      </div>

      <!-- RIGHT: panel de resumen / acciones / tabla pequeña -->
      <aside class="card-right">
        <div class="panel-title">Información rápida</div>
        <div class="panel-body">
          <p><strong>ID:</strong> {{ $usuario->id }}</p>
          <p><strong>Creado:</strong> {{ optional($usuario->created_at)->format('Y-m-d') ?? '—' }}</p>
          <p><strong>Rol actual:</strong> {{ $usuario->id_rol }}</p>
          <p><strong>Estado:</strong> {{ $usuario->estado }}</p>

          <hr>

          <div class="mb-2">
            <button class="btn btn-outline-danger w-100" onclick="if(confirm('¿Eliminar usuario?')) { document.getElementById('delForm').submit(); }">
              <i class="bi bi-trash-fill me-1"></i> Eliminar usuario
            </button>
            <form id="delForm" action="{{ route('usuario.eliminar', ['id' => $usuario->id]) }}" method="POST" style="display:none;">
              @csrf
              @method('DELETE')
            </form>
          </div>

          <small class="text-muted">Aquí puedes mostrar una lista pequeña de relaciones, estadísticas o acciones rápidas.</small>
        </div>
      </aside>

    </div> <!-- end user-card -->
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <span style="color:var(--footer-grey); font-weight:600;">Edwin Santana &nbsp;·&nbsp; Jesus Eduardo</span>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS: eye, strength and submit -->
  <script>
    function togglePass(){
      const input = document.getElementById('contrasena');
      const icon = document.getElementById('eyeIcon');
      if(!input) return;
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye-slash-fill','bi-eye-fill');
      } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-fill','bi-eye-slash-fill');
      }
    }

    (function(){
      const pwd = document.getElementById('contrasena');
      const fill = document.getElementById('strengthFill');
      const txt  = document.getElementById('strengthText');
      if(pwd){
        pwd.addEventListener('input', function(){
          const v = this.value;
          let score = 0;
          if (v.length >= 6 && v.length <= 12) score++;
          if (/[A-Z]/.test(v)) score++;
          if (/\d/.test(v)) score++;
          if (/[.,@!?:;_\-#\$%\^&\*\(\)\[\]\{\}<>\+=]/.test(v)) score++;

          if (!v) { fill.style.width = '0%'; txt.innerText = ''; return; }

          if (score <= 1) {
            fill.style.width = '25%'; fill.style.background = '#dc3545';
            txt.innerText = 'Contraseña débil'; txt.style.color = '#dc3545';
          } else if (score === 2) {
            fill.style.width = '50%'; fill.style.background = '#ffb020';
            txt.innerText = 'Contraseña media'; txt.style.color = '#ffb020';
          } else if (score === 3) {
            fill.style.width = '75%'; fill.style.background = '#2fb66a';
            txt.innerText = 'Contraseña buena'; txt.style.color = '#2fb66a';
          } else {
            fill.style.width = '100%'; fill.style.background = '#0f9d58';
            txt.innerText = 'Contraseña fuerte'; txt.style.color = '#0f9d58';
          }
        });
      }
    })();

    (function(){
      const form = document.getElementById('usuarioEditForm');
      const btn = document.getElementById('btnSave');
      const redirectUrl = @json(route('usuario.ver'));

      if(!form || !btn) return;

      btn.addEventListener('click', async function(){
        const fd = new FormData(form);
        if(!fd.has('_method')) fd.append('_method','PUT');

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Guardando...';

        try {
          const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

          const resp = await fetch(form.action, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': token,
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: fd,
            credentials: 'same-origin'
          });

          if(resp.ok){
            // success -> redirect
            window.location.href = redirectUrl;
            return;
          } else if(resp.status === 422) {
            const json = await resp.json().catch(()=>null);
            let msg = 'Errores de validación.';
            if (json && json.errors) msg = Object.values(json.errors).flat().join('\\n');
            alert(msg);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar Información';
            return;
          } else {
            // fallback non-ok: submit normal
            form.submit();
            return;
          }
        } catch(e) {
          console.error(e);
          form.submit();
          return;
        }
      });
    })();
  </script>
</body>
</html>
