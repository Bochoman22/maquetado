<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recuperación de Contraseña</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
    .container { max-width: 600px; margin: 30px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
    .content { padding: 30px; color: #333; line-height: 1.6; }
    .button { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; font-weight: bold; }
    .footer { background-color: #f8f8f8; padding: 20px; text-align: center; font-size: 12px; color: #666; }
    .warning { background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Recuperación de Contraseña</h1>
    </div>
    
    <div class="content">
      <p>Hola,</p>
      <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta. Si no realizaste esta solicitud, puedes ignorar este correo.</p>
      <p>Para restablecer tu contraseña, haz clic en el siguiente botón:</p>
      <center>
        <a href="{{ $resetLink }}" class="button">Restablecer Contraseña</a>
      </center>
      <p>O copia y pega el siguiente enlace en tu navegador:</p>
      <p style="word-break: break-all; color: #667eea;">{{ $resetLink }}</p>
      <div class="warning">
        <strong>⚠️ Importante:</strong> Este enlace expirará en 1 hora por razones de seguridad.
      </div>
      <p>Si no solicitaste restablecer tu contraseña, no es necesario realizar ninguna acción.</p>
      <p>Saludos,<br>El equipo de soporte</p>
    </div>
    
    <div class="footer">
      <p>Del pensamiento a la palabra, sin barreras</p>
      <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
    </div>
  </div>
</body>
</html>
