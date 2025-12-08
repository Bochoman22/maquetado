<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* estilos como los tuyos */
        @charset "UTF-8";
        :root { --azul-puebla: #005BAC; --amarillo-claro: #FFD447; }
        html, body { height: 100%; margin: 0; font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #667eea 0%, #4743bf 100%); display: flex; justify-content: center; align-items: center; }
        .container { display: flex; max-width: 1200px; width: 100%; background: white; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); overflow: hidden; }
        .login-card { flex: 1; padding: 50px 40px; display: flex; flex-direction: column; justify-content: center; }
        .logo-space { text-align: center; margin-bottom: 30px; }
        .logo-space img { width: 100px; height: auto; }
        h2 { text-align: center; color: var(--azul-puebla); margin-bottom: 10px; font-size: 28px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 30px; font-size: 14px; }
        .input-group { position: relative; margin-bottom: 25px; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 18px; }
        .input-group input { width: 100%; padding: 15px 15px 15px 50px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 15px; transition: all 0.3s; }
        .input-group input:focus { outline: none; border-color: var(--azul-puebla); box-shadow: 0 0 0 3px rgba(0, 91, 172, 0.1); }
        button[type="submit"] { width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #3528c8 100%); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .back-button { width: 100%; padding: 15px; background-color: #e0e0e0; color: #333; border: none; border-radius: 10px; font-size: 16px; margin-top: 15px; display:flex; align-items:center; justify-content:center; gap:8px; }
        .info-text { flex: 1; background: linear-gradient(135deg, #667eea 0%, #3726a5 100%); color: white; display: flex; align-items: center; justify-content: center; padding: 50px; }
        .info-text h1 { font-size: 2.5rem; line-height: 1.3; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
        .info-text span { color: var(--amarillo-claro); }
        @media (max-width: 768px) { .container { flex-direction: column; margin:20px; } .info-text { padding:30px; } .login-card { padding:30px 20px; } }
    </style>
</head>
<body>

<div class="container">
    <div class="login-card">
        <div class="logo-space">
            <img src="{{ asset('img/escuela.png') }}" alt="Logo de la escuela">
        </div>
        
        <h2>Recuperar Contraseña</h2>
        <p class="subtitle">Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña</p>

        <form id="recoveryForm" method="POST" action="{{ route('recuperar.send') }}">
            @csrf
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="emailInput" name="email" placeholder="Correo electrónico registrado" required>
            </div>
            <button type="submit" id="btnEnviar">Enviar enlace de recuperación</button>
        </form>

        <button type="button" class="back-button" onclick="window.location.href='{{ url('/login') }}'">
            <i class="fas fa-arrow-left"></i>
            Volver al inicio de sesión
        </button>
    </div>

    <div class="info-text">
        <h1>Del pensamiento <span>a la palabra,</span><br> sin barreras</h1>
    </div>
</div>

<script>
document.getElementById("recoveryForm").addEventListener("submit", function(e){
    e.preventDefault();
    const btnEnviar = document.getElementById('btnEnviar');
    const emailInput = document.getElementById('emailInput');
    btnEnviar.disabled = true;
    btnEnviar.textContent = 'Enviando...';
    const formData = new FormData(this);

    fetch('{{ route("recuperar.send") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async res => {
        btnEnviar.disabled = false;
        btnEnviar.textContent = 'Enviar enlace de recuperación';
        const data = await res.json().catch(()=>null);

        if (res.status === 422 && data && data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            const firstMsg = data.errors[firstKey][0];
            Swal.fire({ icon: 'error', title: 'Error de validación', text: firstMsg });
            return;
        }

        if (data && data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: '¡Correo enviado!',
                text: data.message,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#667eea'
            }).then(()=> {
                window.location.href = '{{ url("/login") }}';
            });
            emailInput.value = '';
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: (data && data.message) ? data.message : 'No se pudo procesar tu solicitud', confirmButtonColor: '#667eea' });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btnEnviar.disabled = false;
        btnEnviar.textContent = 'Enviar enlace de recuperación';
        Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo conectar con el servidor. Por favor, intenta nuevamente.', confirmButtonColor: '#667eea' });
    });
});
</script>

</body>
</html>
