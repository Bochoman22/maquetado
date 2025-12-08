<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Usuarios</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    @include('partials.theme-toggle')
    <h3 style="text-align:center">Reporte de Usuarios</h3>
    <p>Generado: {{ now()->format('Y-m-d H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Ape. Paterno</th>
                <th>Ape. Materno</th>
                <th>Correo</th>
                <th>Fecha</th>
                <th>Rol</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->nombre }}</td>
                    <td>{{ $u->apepaterno }}</td>
                    <td>{{ $u->apematerno }}</td>
                    <td>{{ $u->correo }}</td>
                    <td>{{ optional($u->fecha) ? \Carbon\Carbon::parse($u->fecha)->format('Y-m-d') : '' }}</td>
                    <td>{{ $u->rol_nombre ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
