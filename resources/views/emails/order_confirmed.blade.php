<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Pedido</title>
</head>
<body>
    <h1>Gracias por tu compra, {{ $order->name }}!</h1>

    <p>Hemos recibido tu pedido con los siguientes detalles:</p>

    <ul>
        @foreach ($order->cart as $item)
            <li>{{ $item['quantity'] }} x {{ $item['name'] }} @if($item['size']) (Talla: {{ $item['size'] }}) @endif - €{{ number_format($item['price'], 2) }}</li>
        @endforeach
    </ul>

    <p><strong>Total:</strong> €{{ number_format($order->amount, 2) }}</p>

    @if($order->dorsal)
        <p><strong>Dorsal:</strong> {{ $order->dorsal }}</p>
    @endif

    @if($order->nombre_personalizado)
        <p><strong>Nombre Personalizado:</strong> {{ $order->nombre_personalizado }}</p>
    @endif

    <p>¡Gracias por confiar en nosotros!</p>
</body>
</html>