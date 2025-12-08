<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Restablecer Contraseña</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

  <div class="container">
    <div class="login-card">
      <div class="logo-space">
        <img src="{{ asset('img/escuela.png') }}" alt="Logo de la escuela">
      </div>

      <h2>Restablecer Contraseña</h2>
      <p style="text-align: center; color: #666; margin-bottom: 20px;">
        Ingresa tu nueva contraseña
      </p>

      <form id="resetPasswordForm">
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Nueva contraseña" required minlength="8">
          <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmar contraseña" required minlength="8">
          <i class="fas fa-eye toggle-password" id="togglePasswordConfirm"></i>
        </div>

        <button type="submit">Restablecer contraseña</button>

        <div class="register-link" style="text-align: center; margin-top: 15px;">
          <a href="{{ url('/login') }}">
            <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
          </a>
        </div>
      </form>
    </div>

    <div class="info-text">
      <h1>Del pensamiento <span>a la palabra,</span><br> sin barreras </h1>
    </div>
  </div>

<script>
  // Toggle contraseña
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");
  togglePassword.addEventListener("click", () => {
    passwordInput.type = passwordInput.type === "password" ? "text" : "password";
    togglePassword.classList.toggle("fa-eye");
    togglePassword.classList.toggle("fa-eye-slash");
  });

  const togglePasswordConfirm = document.getElementById("togglePasswordConfirm");
  const passwordConfirmInput = document.getElementById("password_confirmation");
  togglePasswordConfirm.addEventListener("click", () => {
    passwordConfirmInput.type = passwordConfirmInput.type === "password" ? "text" : "password";
    togglePasswordConfirm.classList.toggle("fa-eye");
    togglePasswordConfirm.classList.toggle("fa-eye-slash");
  });

  // Envío del formulario
  document.getElementById("resetPasswordForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const password = document.getElementById("password").value;
    const passwordConfirm = document.getElementById("password_confirmation").value;

    if (password !== passwordConfirm) {
      Swal.fire({ icon: "error", title: "Error", text: "Las contraseñas no coinciden" });
      return;
    }

    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Actualizando...';

    fetch("{{ url('/reset-password') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": "{{ csrf_token() }}",
        "Accept": "application/json"
      },
      body: formData
    })
    .then(async res => {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Restablecer contraseña';
      const data = await res.json().catch(()=>null);

      if (res.status === 422 && data && data.errors) {
        const firstKey = Object.keys(data.errors)[0];
        const firstMsg = data.errors[firstKey][0];
        Swal.fire({ icon: "error", title: "Error de validación", text: firstMsg });
        return;
      }

      if (data && data.status === 'success') {
        Swal.fire({ icon: "success", title: "¡Contraseña actualizada!", text: data.message, confirmButtonText: 'Ir a iniciar sesión' })
        .then(()=> { window.location.href = "{{ url('/login') }}"; });
      } else {
        Swal.fire({ icon: "error", title: "Error", text: (data && data.message) ? data.message : "No se pudo actualizar tu contraseña" });
      }
    })
    .catch(err => {
      console.error(err);
      submitBtn.disabled = false;
      submitBtn.textContent = 'Restablecer contraseña';
      Swal.fire({ icon: "error", title: "Error", text: "Hubo un problema al procesar tu solicitud" });
    });
  });
</script>

</body>
</html>
