<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Recuperar contraseña</title>

  <!-- íconos (Font Awesome) y Bootstrap icons solo si los usas -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- ESTILOS (tomados y ajustados de tu bloque) -->
  <style>
    @charset "UTF-8";
    :root { --azul-puebla: #005BAC; --amarillo-claro: #FFD447; --accent:#667eea; --accent2:#3726a5; }

    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #4743bf 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      padding: 20px;
      color: #25343e;
    }

    /* Contenedor principal tipo card dividido (form + panel info) */
    .container-card {
      display: flex;
      max-width: 1000px;
      width: 100%;
      background: white;
      border-radius: 16px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    /* panel formulario */
    .login-card {
      flex: 1;
      padding: 44px 36px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 12px;
    }

    .logo-space { text-align:center; margin-bottom: 18px; }
    .logo-space img { width: 96px; height:auto; border-radius:8px; background:#fff; padding:6px; box-shadow:0 4px 18px rgba(0,0,0,0.08); }

    h2 {
      text-align: center;
      color: var(--azul-puebla);
      margin: 6px 0 6px;
      font-size: 26px;
    }

    .subtitle {
      text-align: center;
      color: #666;
      margin-bottom: 18px;
      font-size: 14px;
    }

    /* input con ícono */
    .input-group-icon {
      position: relative;
      margin-bottom: 18px;
    }
    .input-group-icon .icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      font-size: 18px;
      pointer-events: none;
    }
    .input-group-icon input[type="email"] {
      width: 100%;
      padding: 14px 14px 14px 48px;
      border: 2px solid #e6e9ef;
      border-radius: 10px;
      font-size: 15px;
      transition: all .25s;
      background: #fff;
      color: #25343e;
    }
    .input-group-icon input[type="email"]::placeholder { color:#9aa3ad; }
    .input-group-icon input[type="email"]:focus {
      outline: none;
      border-color: var(--azul-puebla);
      box-shadow: 0 8px 28px rgba(0,91,172,0.08);
    }

    /* Botones */
    .btn-primary-custom {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #667eea 0%, #3528c8 100%);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 6px;
      box-shadow: 0 10px 24px rgba(54,40,240,0.12);
    }

    .btn-back {
      width: 100%;
      padding: 12px;
      background-color: #f1f3f5;
      color: #333;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      margin-top: 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      gap: 8px;
      cursor: pointer;
    }

    .small-note {
      font-size: .86rem;
      color: #6b7280;
      text-align: center;
      margin-top: 12px;
    }

    /* panel lateral informativo */
    .info-text {
      flex: 1;
      min-width: 320px;
      background: linear-gradient(135deg, #667eea 0%, #3726a5 100%);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }
    .info-text h1 {
      font-size: 2.1rem;
      line-height: 1.2;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
      margin: 0;
      text-align: center;
    }
    .info-text span { color: var(--amarillo-claro); }

    /* mensajes de error / success (estilo simple) */
    .alert-custom {
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 0.9rem;
      margin-bottom: 8px;
    }
    .alert-success { background:#e6fff0; color:#0f9d58; border:1px solid rgba(15,157,88,0.08); }
    .alert-danger { background:#fff1f0; color:#c0392b; border:1px solid rgba(192,57,43,0.06); }

    /* responsive */
    @media (max-width: 900px) {
      .container-card { flex-direction: column; margin: 16px; }
      .info-text { order: -1; padding: 26px; min-height: 140px; }
      .login-card { padding: 26px; }
    }
  </style>
</head>
<body>

  <div class="container-card" role="main" aria-label="Recuperar contraseña">
    <!-- PANEL FORMULARIO -->
    <div class="login-card">
      <div class="logo-space">
        <img src="{{ asset('img/escuela.png') }}" alt="Logo escuela">
      </div>

      <h2>Recuperar contraseña</h2>
      <p class="subtitle">Introduce el correo con el que te registraste y te enviaremos un enlace para restablecer la contraseña.</p>

      {{-- Mensaje de estado --}}
      @if(session('status'))
        <div class="alert-custom alert-success">
          {{ session('status') }}
        </div>
      @endif

      {{-- Errores --}}
      @if($errors->any())
        <div class="alert-custom alert-danger">
          <ul style="margin:0 0 0 16px; padding:0;">
            @foreach($errors->all() as $err)
              <li style="margin-bottom:4px;">{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- FORM (envío normal al backend, sin JS extra) -->
      <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="input-group-icon">
          <span class="icon"><i class="fa-solid fa-envelope"></i></span>
          <input type="email" name="correo" placeholder="Correo electrónico" value="{{ old('correo') }}" required autocomplete="email" />
        </div>

        <button type="submit" class="btn-primary-custom">
          <i class="fa-solid fa-paper-plane" style="margin-right:8px;"></i> Enviar enlace
        </button>

        <button type="button" class="btn-back" onclick="window.location.href='{{ route('login') }}'">
          <i class="fa-solid fa-arrow-left"></i> Volver al login
        </button>
      </form>

      <div class="small-note">Si no recibes el correo, revisa la carpeta de spam o contacta al administrador.</div>
    </div>

    <!-- PANEL LATERAL INFORMATIVO -->
    <div class="info-text" aria-hidden="true">
      <h1>Del pensamiento <span>a la palabra,</span><br> sin barreras</h1>
    </div>
  </div>

  <!-- (Opcional) bootstrap bundle si lo quieres para comportamientos menores -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
