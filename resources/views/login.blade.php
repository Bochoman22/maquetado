<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>

  <div class="container">
    <div class="login-card">
      <div class="logo-space">
        <img src="{{ asset('img/escuela.png') }}" alt="Logo de la escuela">
      </div>

      <h2>Iniciar Sesión</h2>

      <form id="loginForm">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="email" name="email" placeholder="Correo" required>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Contraseña" required>
          <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        </div>

        <div class="options">
          <label><input type="checkbox"> Recordarme</label>
         <div class="text-center mt-3">
    <a href="{{ route('password.request') }}" class="small">¿Olvidaste tu contraseña?</a>
</div>

        </div>

        <button type="submit">Iniciar sesión</button>

        <div class="register-link">
          ¿No tienes una cuenta?
          <a href="{{ url('/registro') }}">registrar aquí</a>
        </div>
      </form>
    </div>

    <div class="info-text">
      <h1>Del pensamiento <span>a la palabra,</span><br> sin barreras </h1>
    </div>
  </div>

<script>
  // ---- Mostrar alertas de sesión / validación al cargar la página ----
  document.addEventListener('DOMContentLoaded', function () {
    try {
      // Mensajes pasados desde el controlador (registro -> redirect()->with(...))
      const successMsg = {!! json_encode(session('success')) !!};
      const errorMsg = {!! json_encode(session('error')) !!};
      const validationErrors = {!! json_encode($errors->all()) !!};

      if (successMsg) {
        Swal.fire({
          icon: 'success',
          title: '¡Listo!',
          text: successMsg,
          confirmButtonText: 'Continuar'
        });
      }

      if (errorMsg) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: errorMsg
        });
      }

      if (validationErrors && validationErrors.length > 0) {
        // Muestra el primer error o todos concatenados
        Swal.fire({
          icon: 'error',
          title: 'Errores',
          html: validationErrors.join('<br>')
        });
      }

      // Verificar si hay message de timeout via querystring (mantengo tu lógica)
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('timeout') === '1') {
        Swal.fire({
          icon: 'warning',
          title: 'Sesión expirada',
          text: 'Tu sesión ha expirado por inactividad. Por favor, inicia sesión nuevamente.',
          confirmButtonText: 'Entendido'
        });
        window.history.replaceState({}, document.title, window.location.pathname);
      }
    } catch (e) {
      console.error('Error al mostrar alertas:', e);
    }
  });
</script>

<script>
  // Mostrar/Ocultar contraseña
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");

  if (togglePassword && passwordInput) {
    togglePassword.addEventListener("click", () => {
      passwordInput.type = passwordInput.type === "password" ? "text" : "password";
      togglePassword.classList.toggle("fa-eye");
      togglePassword.classList.toggle("fa-eye-slash");
    });
  }

  // Login AJAX apuntando a la ruta POST /login de Laravel
  document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("{{ url('/login') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
      },
      body: formData
    })
    .then(async res => {
      // si el backend devuelve JSON con status y message
      const contentType = res.headers.get('content-type') || '';
      if (contentType.includes('application/json')) {
        return res.json();
      } else {
        // Manejo básico si devuelve una vista (no JSON)
        const text = await res.text();
        return { status: res.ok ? 'success' : 'error', message: text };
      }
    })
    .then(data => {
      if (data.status === 'success') {

        Swal.fire({
          position: "top-end",
          icon: "success",
          title: "Inicio de sesión exitoso",
          showConfirmButton: false,
          timer: 1500
        }).then(() => {
          window.location.href = "{{ url('/index') }}";
        });

      } else {
        // Si el back devuelve errores de validación en data.errors, los mostramos
        if (data.errors && typeof data.errors === 'object') {
          const flat = Object.values(data.errors).flat();
          Swal.fire({
            icon: "error",
            title: "Errores",
            html: flat.join('<br>')
          });
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: data.message || 'Credenciales inválidas'
          });
        }
      }
    })
    .catch(err => {
      console.error(err);
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Hubo un problema al procesar tu solicitud"
      });
    });
  });
</script>

</body>
</html>
