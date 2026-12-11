<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clima Bogotá - Consumo API</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; padding: 20px; }
        .card { border: 1px solid #cbd5e1; border-radius: 10px; padding: 20px; }
        .err { color: #b91c1c; background: #fee2e2; padding: 12px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Consulta de Clima (Bogotá)</h1>

        @if($datos)
            <p><strong>Temperatura actual:</strong> {{ $datos['temperature'] }} °C</p>
            <p><strong>Velocidad del viento:</strong> {{ $datos['windspeed'] }} km/h</p>
            <p><strong>Hora de reporte:</strong> {{ $datos['time'] }}</p>
        @else
            <p class="err">No pudimos consultar el servicio de clima en este momento. Intenta más tarde.</p>
        @endif
    </div>
</body>
</html>