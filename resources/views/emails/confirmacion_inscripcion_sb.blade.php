<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Confirmación de inscripción</title>
</head>
<body>
    <h2>¡Hola {{ $inscripcion->nombre_apellidos_jugador }}!</h2>

    <p>Tu inscripción para la Semana Blanca ha sido recibida correctamente.</p>

    <h3>Datos de inscripción:</h3>
    <ul>
        <li><strong>Nombre del jugador:</strong> {{ $inscripcion->nombre_apellidos_jugador }}</li>
        <li><strong>DNI:</strong> {{ $inscripcion->dni_jugador }}</li>
        <li><strong>Fecha de nacimiento:</strong> {{ $inscripcion->fecha_nacimiento }}</li>
        <li><strong>Nombre del responsable:</strong> {{ $inscripcion->nombre_responsable }}</li>
        <li><strong>Teléfono de contacto:</strong> {{ $inscripcion->telefono_contacto }}</li>
        <li><strong>Email:</strong> {{ $inscripcion->email }}</li>
    </ul>

    <h3>Actividades seleccionadas:</h3>

    @foreach($actividadesSeleccionadas as $categoria => $actividades)
        <h4>{{ $categoria }}</h4>
        <ul>
            @foreach($actividades as $actividad)
                <li>{{ $actividad->nombre }}</li>
            @endforeach
        </ul>
    @endforeach

    <p>¡Gracias por confiar en nosotros! Nos vemos en la Semana Blanca.</p>
</body>
</html>
