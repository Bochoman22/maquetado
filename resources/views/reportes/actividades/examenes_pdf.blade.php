<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Exámenes</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width:100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border:1px solid #444; padding:6px; text-align:left; }
        th { background:#eee; }
    </style>
</head>
<body>
    @include('partials.theme-toggle')
    <h3 style="text-align:center;">Reporte de Exámenes</h3>
    <p>Generado: {{ now()->format('Y-m-d H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Creador</th>
                <th>Grupo</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                <th>Puntaje</th>
            </tr>
        </thead>
        <tbody>
        @foreach($items as $it)
            <tr>
                <td>{{ $it->id }}</td>
                <td>{{ $it->titulo }}</td>
                <td>{{ $it->tipo }}</td>
                <td>{{ $it->creador }}</td>
                <td>{{ $it->grupo }}</td>
                <td>{{ optional($it->fecha_inicio) ? \Carbon\Carbon::parse($it->fecha_inicio)->format('Y-m-d H:i') : '' }}</td>
                <td>{{ optional($it->fecha_fin) ? \Carbon\Carbon::parse($it->fecha_fin)->format('Y-m-d H:i') : '' }}</td>
                <td>{{ $it->estado }}</td>
                <td>{{ $it->puntaje_maximo }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
