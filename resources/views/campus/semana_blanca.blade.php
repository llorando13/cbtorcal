<x-app title="Campus Semana Blanca">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
html, body {
    background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

/* Contenedor formulario */
form {
    width: 90%;
    max-width: 540px;
    margin: 40px auto;
    padding: 25px;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 0 15px rgba(0,0,0,.35);
}

/* Banner superior */
.banner-campus {
    width: 90%;
    max-width: 540px;
    margin: 30px auto 10px auto;
    padding: 15px;
    background: #1f3c88;
    color: #fff;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    border-radius: 12px;
}

/* Labels */
label {
    font-weight: bold;
    color: #1f3c88;
    display: block;
    margin-top: 14px;
}

/* Inputs */
.input-container {
    position: relative;
    margin-top: 6px;
}

.input-container input,
.input-container select {
    width: 100%;
    padding: 12px 40px 12px 12px;
    border: 2px solid #1f3c88;
    border-radius: 10px;
    font-size: 15px;
    background: #f8faff;
}

.input-container i {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #1f3c88;
}

/* Actividades */
.actividades-box {
    margin-top: 25px;
    padding: 15px;
    border: 2px dashed #1f3c88;
    border-radius: 12px;
    background: #f4f7ff;
}

.actividad-item {
    margin-bottom: 12px;
}

.actividad-item span {
    margin-left: 8px;
}

/* Botón */
button {
    width: 100%;
    margin-top: 25px;
    background: #1f3c88;
    color: #fff;
    padding: 14px;
    font-size: 18px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: .3s;
}

button:hover {
    background: #142a5e;
}

/* Mensajes */
.success {
    margin-bottom: 15px;
    padding: 12px;
    background: #c7f9cc;
    border-left: 6px solid #2d6a4f;
    border-radius: 8px;
    color: #1b4332;
    font-weight: bold;
}

.error-message {
    margin-top: 5px;
    color: #b80f0a;
    font-weight: bold;
}
input[type="date"] {
    -webkit-appearance: none;
    appearance: none;
    background: #f8faff;
    height: 44px;
}

input[type="date"]::-webkit-date-and-time-value {
    text-align: left;
}
</style>

<div class="banner-campus">
    🏀 Campus Semana Blanca CB Torcal
</div>

<form action="{{ route('inscripcion.sb') }}" method="POST">
@csrf

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="error-message" style="padding:12px; border-left:6px solid #b80f0a; border-radius:8px; margin-bottom:15px; background:#f8d7da; color:#721c24; font-weight:bold;">
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



<label>Email</label>
<div class="input-container">
    <input type="email" name="email" value="{{ old('email') }}" required>
    <i class="fa-solid fa-envelope"></i>
</div>

<label>Nombre y Apellidos del Jugador</label>
<div class="input-container">
    <input type="text" name="nombre_apellidos_jugador" value="{{ old('nombre_apellidos_jugador') }}" required>
    <i class="fa-solid fa-user"></i>
</div>

<label>DNI del Jugador</label>
<div class="input-container">
    <input type="text" name="dni_jugador" value="{{ old('dni_jugador') }}" required>
    <i class="fa-solid fa-id-card"></i>
</div>
@error('dni_jugador')
    <div class="error-message">{{ $message }}</div>
@enderror

<label>Fecha de Nacimiento</label>
<div class="input-container">
    <input
        type="date"
        name="fecha_nacimiento"
        value="{{ old('fecha_nacimiento', $fechaNacimiento ?? '') }}"
        required
        readonly
    >

    <i class="fa-solid fa-calendar-day"></i>
</div>

<label>Nombre del Responsable</label>
<div class="input-container">
    <input type="text" name="nombre_responsable" value="{{ old('nombre_responsable') }}" required>
    <i class="fa-solid fa-user-shield"></i>
</div>

<label>Teléfono de Contacto</label>
<div class="input-container">
    <input type="text" name="telefono_contacto" value="{{ old('telefono_contacto') }}" required>
    <i class="fa-solid fa-phone"></i>
</div>

{{-- 🔥 BLOQUE ACTIVIDADES --}}
<div class="actividades-box">
    <label>Selecciona los grupos de trabajo</label>
    <p style="font-size:14px;color:#555;margin-bottom:10px;">
        Debes seleccionar <strong style="font-size:20px;">al menos 5 actividades de cada bloque</strong>.
    </p>
    <p style="color:red;">“La organización se reserva la posibilidad de sustituir o alterar las actividades propuestas en caso de que el número de participantes inscritos sea insuficiente para su correcto desarrollo“</p>

    @foreach($actividades as $categoria => $grupo)
        <h4 style="margin-top:20px;text-transform:uppercase;">
            @if($categoria == 'bote') 🏀 Bote y Finalización @endif
            @if($categoria == 'tiro') 🎯 Tiro @endif
            @if($categoria == '1x1') 🔥 1x1 y Táctica Individual @endif
        </h4>

        @foreach($grupo as $actividad)
            <div class="actividad-item">
                <label>
                    <input type="checkbox" name="actividades[]" value="{{ $actividad->id }}"
                    {{ (is_array(old('actividades')) && in_array($actividad->id, old('actividades'))) ? 'checked' : '' }}>

                    <span>
                        <strong>{{ $actividad->nombre }}</strong><br>
                        <span style="color:grey;">⛹️➡️ {{ $actividad->descripcion }}</span>
                    </span>
                </label>
            </div>
        @endforeach
    @endforeach

    <!--@error('actividades')-->
    <!--    <div class="error-message">Debes seleccionar al menos una actividad.</div>-->
    <!--@enderror-->
</div>

<p style="color:red; margin-top:10px;">El pago se hará en efectivo a los monitores el primer día de campus</p>
<button type="submit">Inscribirse</button>
</form>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const minPorCategoria = 5;
    const submitButton = document.querySelector('button[type="submit"]');

    function updateCheckboxes() {
        const categorias = {};

        // Agrupar checkboxes por data-categoria
        document.querySelectorAll('input[name="actividades[]"]').forEach(cb => {
            const cat = cb.closest('h4').dataset.categoria;
            if (!categorias[cat]) categorias[cat] = [];
            if (cb.checked) categorias[cat].push(cb);
        });

        // Verificar si cada categoría tiene al menos 5 seleccionadas
        let valido = true;
        for (let cat in categorias) {
            if (categorias[cat].length < minPorCategoria) valido = false;
        }

        submitButton.disabled = !valido;
    }

    document.querySelectorAll('input[name="actividades[]"]').forEach(cb => {
        cb.addEventListener('change', updateCheckboxes);
    });

    updateCheckboxes();
});
</script>






</x-app>
