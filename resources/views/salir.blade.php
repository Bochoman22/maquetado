<!DOCTYPE html>
<html>
<head>
    <title>Salir</title>
</head>
<body>

    <h1>¿Deseas cerrar sesión?</h1>

    <!-- Botón que SÍ cierra sesión -->
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>

    <br>

    <!-- Botón para regresar sin cerrar sesión -->
    <a href="{{ route('inicio') }}">Cancelar</a>

</body>
</html>
