<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contraseña restablecida</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6fb; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
    .card { background:white; padding:30px; border-radius:8px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); text-align:center; max-width:500px; }
    .success { color: #2d9a4a; font-weight:700; font-size:22px; }
    a.button { display:inline-block; margin-top:20px; padding:10px 20px; background:#667eea; color:white; border-radius:6px; text-decoration:none; }
  </style>
</head>
<body>
  <div class="card">
    <div class="success">¡Contraseña actualizada!</div>
    <p>Tu contraseña ha sido restablecida exitosamente. Ahora puedes iniciar sesión con tu nueva contraseña.</p>
    <a class="button" href="{{ url('/login') }}">Ir a iniciar sesión</a>
  </div>
</body>
</html>
