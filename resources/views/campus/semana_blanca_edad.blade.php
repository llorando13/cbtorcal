<x-app title="Campus Semana Blanca">

<style>
body {
    background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

.form-edad {
    max-width: 420px;
    margin: 80px auto;
    padding: 25px;
    background: white;
    border-radius: 14px;
    box-shadow: 0 0 15px rgba(0,0,0,.35);
    text-align: center;
}

button {
    width: 100%;
    margin-top: 20px;
    background: #1f3c88;
    color: white;
    padding: 14px;
    font-size: 18px;
    border: none;
    border-radius: 10px;
}
</style>

<div class="form-edad">
    <h2>Fecha de nacimiento del jugador</h2>

    <form action="{{ route('campus-semana-blanca') }}" method="GET">
        <input
            type="date"
            name="fecha_nacimiento"
            required
            style="width:100%;padding:12px;border-radius:8px;border:2px solid #1f3c88;">

        <button type="submit">Continuar</button>
    </form>
</div>

</x-app>
