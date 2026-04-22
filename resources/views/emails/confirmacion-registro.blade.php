<x-mail::message>
# Hola {{ $usuario->name }}

Gracias por realizar su preinscripción.

Su número de serie asignado es: **{{ $usuario->nSerie }}**

A continuación, te mostramos un resumen de tus respuestas al formulario:

---

## 🧾 Datos del Responsable

- **Nombre:** {{ $usuario->name }}
- **Email:** {{ $usuario->email }}
- **Domicilio:** {{ $usuario->domicilio }}
- **Localidad:** {{ $usuario->localidad }}
- **Código Postal:** {{ $usuario->codigoPostal }}
- **DNI:** {{ $usuario->dni }}
- **Consentimiento de Pago:** {{ $usuario->consentimientoPago ? 'Sí' : 'No' }}
- **Titular de Cuenta:** {{ $usuario->titularCuenta }}
- **IBAN:** {{ $usuario->iban }}

---

## 🧒 Datos del Jugador o Jugadores

@forelse ($jugadores as $index => $jugador)
### Jugador {{ $index + 1 }}

- **Nombre:** {{ $jugador->nombre }}
- **Apellidos:** {{ $jugador->apellidos }}
- **Sexo:** {{ $jugador->sexo }}
- **Fecha de Nacimiento:** {{ \Carbon\Carbon::parse($jugador->fechaNacimiento)->format('d/m/Y') }}
- **Centro de Procedencia:** {{ $jugador->centroProcedencia }}
- **Talla de Sudadera:** {{ $jugador->tallaSudadera }}

@empty
_No se registraron jugadores._
@endforelse

---

**¡RECUERDE!**  
El importe de la preinscripción (**CINCUENTA EUROS - 50 €**) será cargado mediante domiciliación bancaria en la cuenta consignada, a partir del día **01/07/2025**. Rogamos provea los fondos oportunos para que el cargo sea convenientemente atendido.

El importe será descontado de la primera cuota de la temporada 25/26.  
**No se realizarán devoluciones si no se completa la inscripción definitiva.**

<br>

Saludos,  
{{ config('app.name') }}
</x-mail::message>
