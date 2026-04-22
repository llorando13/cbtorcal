<!DOCTYPE html>
<html>
<body style="font-family: Arial; background: #fafafa; padding: 20px;">
    <div style="border: 2px solid #D62828; border-radius: 10px; padding: 20px; background: #fff;">
        <h2 style="color:#D62828;">🎄 ¡Gracias por inscribirte al Campus de Navidad! 🎅</h2>

        <p>Hola <strong>{{ $inscripcion->nombre_responsable }}</strong>,</p>

        <p>Se ha registrado correctamente la inscripción para:</p>

        <ul>
            <li><strong>Jugador:</strong> {{ $inscripcion->nombre_apellidos_jugador }}</li>
            <li><strong>DNI:</strong> {{ $inscripcion->dni_jugador }}</li>
            <li><strong>Turnos:</strong> 
                {{ $inscripcion->turnos === 'ambos' ? 'Ambos turnos' : ($inscripcion->turnos === 'turno_1' ? 'Turno 1' : 'Turno 2') }}
            </li>
            <li><strong>Importe:</strong> {{ $inscripcion->ingreso }}€</li>
        </ul>

        <!--<p>📢 <b>Recuerda realizar el ingreso en el club para confirmar la plaza.</b></p>-->

        <p style="margin-top: 20px;">¡Te esperamos! 🏀🏀🏀</p>
    </div>
</body>
</html>
