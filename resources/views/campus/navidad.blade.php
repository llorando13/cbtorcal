<x-app title="Campus Navidad">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
html {
    background: linear-gradient(180deg, #165B33, #146B3A, #C7F9CC);
}

    /* 🎄 Fondo con gradiente estilo Navidad */
    body {
        background: linear-gradient(180deg, #165B33, #146B3A, #C7F9CC);
        font-family: 'Arial', sans-serif;
        padding-bottom: 60px;
        min-height: 100dvh;
    }

    /* 🎁 Caja del formulario */
    form {
        width: 90%;
        max-width: 520px;
        margin: 50px auto;
        padding: 25px;
        border: 4px solid #8B0000;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 0 15px rgba(0,0,0,.35);
        animation: fadeIn .7s ease-in-out;
        position: relative;
    }

    /* ⭐️ Decoración a los lados del formulario */
    form::before, form::after {
        content: "🎄";
        font-size: 40px;
        position: absolute;
        top: -15px;
        animation: balanceo 1.5s infinite ease-in-out;
    }
    form::before {
        left: -25px;
    }
    form::after {
        right: -25px;
        transform: rotateY(180deg);
    }

    @keyframes balanceo {
        0% { transform: rotate(0deg); }
        50% { transform: rotate(10deg); }
        100% { transform: rotate(0deg); }
    }

    /* ❄️ Etiquetas */
    label {
        font-weight: bold;
        color: #8B0000;
        display: block;
        margin-top: 12px;
        font-size: 15px;
    }

    /* 📌 Inputs con iconos */
    .input-container {
        position: relative;
        margin-top: 5px;
    }

    .input-container input,
    .input-container select {
        width: 100%;
        padding: 12px 40px 12px 12px;
        border: 2px solid #165B33;
        border-radius: 10px;
        font-size: 15px;
        background: #F5FFFA;
    }

    .input-container i {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #165B33;
        font-size: 18px;
    }

    /* 🔔 Botón */
    button {
        width: 100%;
        margin-top: 22px;
        background: #B80F0A;
        color: #fff;
        padding: 14px;
        font-size: 19px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: .3s;
    }

    button:hover {
        background: #7A0C08;
        transform: scale(1.05);
    }

    /* 🎉 Mensaje de éxito */
    .success {
        width: 90%;
        max-width: 520px;
        margin: 15px auto;
        padding: 15px;
        background: #46e06f;
        border-left: 8px solid #1a8c3a;
        border-radius: 8px;
        color: #0f4d1f;
        font-weight: bold;
        animation: bounceIn .7s ease;
    }

    @keyframes fadeIn {
        from { opacity:0; transform:translateY(-10px); }
        to { opacity:1; transform:translateY(0); }
    }

    @keyframes bounceIn {
        0% { transform: scale(.5); opacity:.2; }
        60% { transform: scale(1.05); opacity:1; }
        100% { transform: scale(1); }
    }
/* 💡 Luces navideñas repartidas por todo el body */
body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    pointer-events: none;
    top: 0;
    left: 0;
    background-image:
        radial-gradient(circle, red 2px, transparent 4px),
        radial-gradient(circle, cyan 2px, transparent 4px),
        radial-gradient(circle, white 2px, transparent 4px),
        radial-gradient(circle, orange 2px, transparent 4px),
        radial-gradient(circle, yellow 2px, transparent 4px),
        radial-gradient(circle, blue 2px, transparent 4px);
    background-size: 80px 80px;
    animation: parpadeo 1.5s infinite;
}

/* 🎨 Parpadeo de cada color por separado */
@keyframes parpadeo {
    0% {
        filter: brightness(0.4);
    }
    20% {
        filter: brightness(1.5);
    }
    40% {
        filter: brightness(0.6);
    }
    60% {
        filter: brightness(1.4);
    }
    80% {
        filter: brightness(0.5);
    }
    100% {
        filter: brightness(1.3);
    }
}

.error-message {
    color: #B80F0A;          /* Texto rojo oscuro */
    background-color: #F8D7DA; /* Fondo rojo claro */
    border-left: 4px solid #B80F0A;
    padding: 8px 12px;
    border-radius: 6px;
    margin-top: 5px;
    font-weight: bold;
}

.banner-navidad {
    width: 90%;
    max-width: 520px;
    margin: 30px auto 10px auto;
    padding: 15px;
    background: #B80F0A;          /* Rojo navideño */
    color: #fff;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    border-radius: 12px;
    border: 3px solid #8B0000;
    box-shadow: 0 0 10px rgba(0,0,0,.3);
    animation: bounceIn .7s ease; /* Usamos la misma animación que el mensaje de éxito */
}





@media (max-width: 600px) {
    .input-container input,
    .input-container select {
        font-size: 14px;
        padding: 10px 5px 10px 10px;
    }

    .input-container i {
        font-size: 16px;
        right: 8px;
    }
}

</style>



    <div class="banner-navidad">
    🎄 Campus Navidad CBTORCAL 🎄
</div>

    <form action="{{ route('inscripcion.navidad') }}" method="POST">
    @csrf

<div class="luces-navidad">
    <span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span>
</div>


    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <label>Email:</label>
    <div class="input-container">
        <input type="email" name="email" required>
        <i class="fa-solid fa-envelope"></i>
    </div>

    <label>Nombre y Apellidos del Jugador:</label>
    <div class="input-container">
        <input type="text" name="nombre_apellidos_jugador" required>
        <i class="fa-solid fa-user"></i>
    </div>

    <label>DNI del Jugador:</label>
    <div class="input-container">
        <input type="text" name="dni_jugador" required>
        <i class="fa-solid fa-id-card"></i>
    </div>
    @error('dni_jugador')
        <div class="error-message">{{ $message }}</div>
    @enderror

    <label>Fecha de Nacimiento:</label>
    <div class="input-container">
        <input type="date" name="fecha_nacimiento" required>
        <i class="fa-solid fa-calendar-day"></i>
    </div>

    <label>Nombre del Responsable:</label>
    <div class="input-container">
        <input type="text" name="nombre_responsable" required>
        <i class="fa-solid fa-user-shield"></i>
    </div>

    <label>Teléfono de Contacto:</label>
    <div class="input-container">
        <input type="text" name="telefono_contacto" required>
        <i class="fa-solid fa-phone"></i>
    </div>

    <label>Turnos:</label>
    <div class="input-container">
        <select name="turnos" required>
            <option value="turno_1">Turno 1</option>
            <option value="turno_2">Turno 2</option>
            <option value="ambos">Ambos turnos</option>
        </select>
        <i class="fa-solid fa-gift"></i>
    </div>

    <button type="submit">🎁 Inscribirse 🎄</button>
</form>




<script>
document.addEventListener("DOMContentLoaded", () => {
    const snow = document.createElement("canvas");
    snow.style.position = "fixed";
    snow.style.top = "0";
    snow.style.left = "0";
    snow.style.pointerEvents = "none";
    snow.style.width = "100%";
    snow.style.height = "100%";
    snow.style.zIndex = "9999";
    document.body.appendChild(snow);

    const ctx = snow.getContext("2d");
    const flakes = [];
    const maxFlakes = 120;

    function newFlake() {
        return {
            x: Math.random() * window.innerWidth,
            y: 0,
            r: Math.random() * 4 + 1,
            d: Math.random() + 1
        };
    }

    for (let i = 0; i < maxFlakes; i++) flakes.push(newFlake());

    function draw() {
        ctx.clearRect(0, 0, snow.width, snow.height);
        ctx.fillStyle = "white";
        ctx.beginPath();
        flakes.forEach(f => {
            ctx.moveTo(f.x, f.y);
            ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2, true);
        });
        ctx.fill();
        move();
    }

    function move() {
        flakes.forEach(f => {
            f.y += f.d;
            if (f.y > window.innerHeight) Object.assign(f, newFlake());
        });
    }

    function loop() {
        draw();
        requestAnimationFrame(loop);
    }
    snow.width = window.innerWidth;
    snow.height = window.innerHeight;
    loop();
});
</script>

</x-app>