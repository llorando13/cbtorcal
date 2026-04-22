<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Matrícula</title>
</head>
<body>
    <h2>Confirmación de Matrícula</h2>

    <p>Estimado/a {{ $inscripcion->nombre_tutor }},</p>

    <p>Hemos recibido correctamente su inscripción. A continuación, le detallamos los datos proporcionados:</p>

    <h3>📌 Datos del Tutor</h3>
    <ul>
        <li><strong>Nombre:</strong> {{ $inscripcion->nombre_tutor }}</li>
        <li><strong>Email:</strong> {{ $inscripcion->email_tutor }}</li>
        <li><strong>DNI:</strong> {{ $inscripcion->dni_tutor }}</li>
        <li><strong>Teléfono:</strong> {{ $inscripcion->movil_tutor }}</li>
    </ul>

    <h3>👦 Datos del Jugador/a</h3>
    <ul>
        <li><strong>Nombre:</strong> {{ $inscripcion->nombre_jugador }} {{ $inscripcion->apellidos_jugador }}</li>
        <li><strong>Sexo:</strong> {{ $inscripcion->sexo_jugador }}</li>
        <li><strong>Fecha Nacimiento:</strong> {{ $inscripcion->fechaNacimiento_jugador }}</li>
        <li><strong>Dorsal:</strong> {{ $inscripcion->dorsal }}</li>
        <li><strong>Talla Camiseta:</strong> {{ $inscripcion->tallaCamiseta }}</li>
        <li><strong>Talla Pantalón:</strong> {{ $inscripcion->tallaPantalon }}</li>
        <li><strong>Nombre en Camiseta:</strong> {{ $inscripcion->nameCamiseta }}</li>
    </ul>

    <p><strong>Número de Serie asignado:</strong> {{ $inscripcion->nSerie }}</p>

    <p>En breve, nuestro equipo se pondrá en contacto con usted en caso de necesitar información adicional.</p>

    <p>Gracias por confiar en nosotros.</p>

    <p><em>Este correo es automático, por favor no lo responda.</em></p>
</body>
</html>
