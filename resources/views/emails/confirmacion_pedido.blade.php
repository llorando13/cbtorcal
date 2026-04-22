<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmación de pedido</title>
</head>
<body>
    <h2>Confirmación de Pedido de Equipación</h2>

<p>Hola, este pedido es para el jugador {{$jugador->name}}</p>

<p>Tu pedido de equipación ha sido registrado con éxito. Estos son los detalles:</p>

<ul>
    <li><strong>Dorsal:</strong> {{ $jugador->dorsal ?? 'N/A' }}</li>
    <li><strong>Talla camiseta:</strong> {{ $jugador->tallaCamiseta ?? 'N/A' }}</li>
    <li><strong>Talla pantalón:</strong> {{ $jugador->tallaPantalon ?? 'N/A' }}</li>
    <li><strong>Nombre en camiseta:</strong> {{ $jugador->nameCamiseta ?? 'N/A' }}</li>
</ul>

<p>Gracias por tu confianza.</p>


    <p><strong>Incluye:</strong></p>
    <ul>
        @if($jugador->camisetaLocal) <li>Camiseta Local</li> @endif
        @if($jugador->camisetaVisitante) <li>Camiseta Visitante</li> @endif
        @if($jugador->cubre) <li>Cubre</li> @endif
        @if($jugador->pantalon) <li>Pantalón</li> @endif
    </ul>
    
    <p><b>Recordad:</b></p>
    <p>
            Precios de las equipaciones
- Camiseta de juego: 15€ (por unidad)
- Camiseta "cubre": 20€
- Pantalón de juego: 15€

El pedido quedará confirmado y se enviará a fábrica una vez se realice el pago por transferencia bancaria  de la totalidad del precio de compra a la cuenta de Cajasur del club.

IBAN: ES8002370603419167426481
Titular: C.B. TORCAL
Concepto: "Pedido Equipaciones" + Nombre Apellidos

Por favor, asegúrese de que los datos introducidos en este formulario son correctos. Una vez enviado, recibirá en su correo la confirmación de envío con un resumen de los datos informados (revise bandeja Spam si no lo recibe). En caso de error podrá acceder al formulario a través del citado correo, para subsanalarlo.

Una vez hecha y pagada la solicitud, no se aceptan devoluciones ni cambios salvo por defectos de fabricación.

Le avisaremos cuando pueda retirar las prendas, mediante e-mail.

Incidencias: escriba por Whatsapp al 640767415

Muchas gracias por su colaboración.
            <br><br>
            <strong>Incidencias:</strong> Whatsapp al 640767415
        </p>

    <p>Gracias por tu colaboración.</p>
</body>
</html>
