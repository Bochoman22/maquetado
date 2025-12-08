<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registro de Usuarios</title>

    <link rel="stylesheet" href="{{ asset('css/registro.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        /* Estilos simples para la barra de fortaleza (puedes moverlos a tu CSS) */
        #password-strength {
            font-size: 14px;
            margin-top: 6px;
        }
        .strength-bar {
            height: 8px;
            width: 100%;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 6px;
        }
        .strength-bar > div {
            height: 100%;
            width: 0%;
            transition: width 200ms ease;
        }
        .toggle-password { border: none; background: transparent; padding: 0; }
    </style>
</head>

<body>

    <div class="registro-container animate-fadein">
        <div class="registro-left animate-slideleft">
            <div class="logo-bg">
                <img src="{{ asset('img/escuela.png') }}" alt="Logo de la escuela">
            </div>
            <h2 class="titulo">SISTEMA DE ESCRITURA</h2>
            <p class="frase">Del pensamiento a la palabra,<br>sin barreras</p>
        </div>

        <div class="registro-right animate-slideright">
            <h3 class="text-center mb-4">Crear Cuenta</h3>

            <form id="registroForm" action="{{ route('usuario.insertar') }}" method="POST" onsubmit="return validarFormulario()">
                @csrf

                <!-- Le indicamos al controlador que, tras crear, redirija a login -->
                <input type="hidden" name="redirect_to" value="login">

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}">
                    <label for="nombre"><i class="bi bi-person-fill"></i> Nombre</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="apepaterno" name="apepaterno" placeholder="Apellido Paterno" value="{{ old('apepaterno') }}">
                    <label for="apepaterno"><i class="bi bi-person-vcard"></i> Apellido Paterno</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="apematerno" name="apematerno" placeholder="Apellido Materno" value="{{ old('apematerno') }}">
                    <label for="apematerno"><i class="bi bi-person-vcard-fill"></i> Apellido Materno</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="correo" name="correo" placeholder="Correo" value="{{ old('correo') }}">
                    <label for="correo"><i class="bi bi-envelope-fill"></i> Correo</label>
                </div>

                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control" id="contrasena" name="contrasena" placeholder="Contrasena" autocomplete="new-password">
                    <label for="contrasena"><i class="bi bi-lock-fill"></i> Contraseña</label>

                    <button type="button" class="toggle-password position-absolute" 
                        style="top:50%; right:12px; transform:translateY(-50%); border:none; background:transparent;" aria-label="mostrar contraseña">
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>

                <div id="password-strength" class="mb-2" aria-live="polite"></div>
                <div class="strength-bar" aria-hidden="true">
                    <div id="strength-bar-fill"></div>
                </div>

                <input type="hidden" name="id_rol" value="3">

                <button type="submit" class="btn btn-primary w-100 mt-3">Guardar Datos</button>
            </form>

            <!-- Botón Salir -->
            <a href="{{ route('login') }}" class="btn btn-secondary w-100 mt-3">Salir</a>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Reglas:
        // - mínimo 6, máximo 12
        // - debe contener número
        // - debe contener mayúscula
        // - debe contener al menos un signo/puntuación entre: . , @ ! ? : ; - _ # $ % & * ( )
        const MIN_LEN = 6;
        const MAX_LEN = 12;
        const PUNCT_REGEX = /[.,@!?:;_\-#\$%\^&\*\(\)\/\\\[\]\{\}<>+=]/;

        function validarFormulario() {
            let campos = ["nombre", "apepaterno", "apematerno", "correo", "contrasena"];
            for (let id of campos) {
                const el = document.getElementById(id);
                if (!el || el.value.trim() === "") {
                    Swal.fire({
                        icon: "error",
                        title: "Campos incompletos",
                        text: "Por favor, completa todos los campos antes de continuar.",
                    });
                    return false;
                }
            }

            // Validación extra en cliente: respetar el rango de longitud
            const pwd = document.getElementById('contrasena').value;
            if (pwd.length < MIN_LEN) {
                Swal.fire({
                    icon: "error",
                    title: "Contraseña muy corta",
                    text: `La contraseña debe tener al menos ${MIN_LEN} caracteres.`
                });
                return false;
            }
            if (pwd.length > MAX_LEN) {
                Swal.fire({
                    icon: "error",
                    title: "Contraseña demasiado larga",
                    text: `La contraseña no debe exceder ${MAX_LEN} caracteres.`
                });
                return false;
            }

            // Reglas restantes
            const hasNumber = /\d/.test(pwd);
            const hasUpper = /[A-Z]/.test(pwd);
            const hasPunct = PUNCT_REGEX.test(pwd);

            if (!hasNumber || !hasUpper || !hasPunct) {
                let faltan = [];
                if (!hasNumber) faltan.push("número");
                if (!hasUpper) faltan.push("mayúscula");
                if (!hasPunct) faltan.push("signo (., @, etc.)");

                Swal.fire({
                    icon: "error",
                    title: "Contraseña incompleta",
                    text: "Falta: " + faltan.join(", ")
                });
                return false;
            }

            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {

            // Elementos
            const toggleBtn = document.querySelector('.toggle-password');
            const passwordInput = document.getElementById('contrasena');
            const strengthText = document.getElementById('password-strength');
            const strengthBarFill = document.getElementById('strength-bar-fill');

            // Toggle password
            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function() {
                    const icon = this.querySelector("i");
                    if (passwordInput.type === "password") {
                        passwordInput.type = "text";
                        if (icon) icon.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
                    } else {
                        passwordInput.type = "password";
                        if (icon) icon.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
                    }
                });
            }

            // Función para actualizar indicador
            function updatePasswordStrength(pwd) {
                if (!strengthText || !strengthBarFill) return;

                let messages = [];
                let strength = "Débil";
                let color = "#d9534f"; // rojo
                let width = 20; // porcentaje de barra base

                const hasNumber = /\d/.test(pwd);
                const hasUpper = /[A-Z]/.test(pwd);
                const hasPunct = PUNCT_REGEX.test(pwd);
                const minLength = pwd.length >= MIN_LEN;
                const withinMax = pwd.length <= MAX_LEN && pwd.length > 0;

                if (!hasNumber) messages.push("Falta un número");
                if (!hasUpper) messages.push("Falta una mayúscula");
                if (!hasPunct) messages.push("Falta un signo (., @, etc.)");
                if (!minLength) messages.push(`Mínimo ${MIN_LEN} caracteres`);
                if (pwd.length > MAX_LEN) messages.push(`Máximo ${MAX_LEN} caracteres`);

                // Conteo de reglas pasadas (no contamos withinMax como regla necesaria para "fuerza")
                const passedRules = [hasNumber, hasUpper, hasPunct, minLength].filter(Boolean).length;

                if (pwd.length === 0) {
                    // sin texto: resetea
                    strengthText.innerHTML = "";
                    strengthBarFill.style.width = "0%";
                    strengthBarFill.style.background = "#e9ecef";
                    return;
                }

                if (pwd.length > MAX_LEN) {
                    strength = "Débil";
                    color = "#d9534f";
                    width = 5;
                } else {
                    if (passedRules <= 1) {
                        strength = "Débil";
                        color = "#d9534f";
                        width = 25;
                    } else if (passedRules === 2 || passedRules === 3) {
                        strength = "Media";
                        color = "#f0ad4e";
                        width = 66;
                    } else if (passedRules === 4) {
                        strength = "Fuerte";
                        color = "#5cb85c";
                        width = 100;
                    }
                }

                strengthText.innerHTML = `
                    <strong style="color:${color};">Fortaleza: ${strength}</strong><br>
                    <span>${messages.length > 0 ? messages.join(", ") : "Todo correcto"}</span>
                `;
                strengthBarFill.style.width = width + "%";
                strengthBarFill.style.background = color;
            }

            // Listener input
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    updatePasswordStrength(this.value);
                });
                // Inicializa en caso de valor previo (old)
                updatePasswordStrength(passwordInput.value || "");
            }

            // ---- SWEETALERT PARA SUCCESS Y ERRORES ----
            try {
                const successMsg = {!! json_encode(session('success')) !!};
                const errorMsg = {!! json_encode(session('error')) !!};
                const correoErrors = {!! json_encode($errors->get('correo')) !!};

                if (successMsg) {
                    // Mostrar y redirigir a login
                    Swal.fire({
                        icon: "success",
                        title: "¡Éxito!",
                        text: successMsg,
                        timer: 1800,
                        showConfirmButton: false,
                        willClose: () => {
                            // fuerza la redirección al login
                            window.location.href = "{{ route('login') }}";
                        }
                    });
                }

                if (errorMsg) {
                    Swal.fire({
                        icon: "error",
                        title: "El sistema detecta correo duplicado",
                        text: errorMsg
                    });
                }

                if (correoErrors && correoErrors.length > 0) {
                    Swal.fire({
                        icon: "error",
                        title: "El sistema detecta correo duplicado",
                        text: correoErrors[0]
                    });
                }
            } catch (e) {
                console.error('Error al mostrar alertas:', e);
            }
        });
        
    </script>
    

</body>
</html>
