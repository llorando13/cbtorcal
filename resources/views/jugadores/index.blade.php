<x-app title="Asistencia">
    <link rel="stylesheet" href="{{asset('css/jugadores.css')}}">

<x-header></x-header>
<div id="app">
  <table>
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Número de Días</th>
        <th>Porcentaje Total</th>
        <th>Comportamiento</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($jugadores as $jugador)
        <tr>
          <td contenteditable="true">{{ $jugador->nombre }}</td>
          <td contenteditable="true">{{ $jugador->dias_asistencia }}</td>
          <td contenteditable="true">{{ $jugador->porcentaje_total }}</td>
          <td contenteditable="true">{{ $jugador->comportamiento }}</td>
          <td>
            <button onclick="guardarCambios({{ $jugador->id }})">Guardar</button>
            <button onclick="eliminarJugador({{ $jugador->id }})">Eliminar</button>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div>
    <div class="agregar"><button onclick="agregarJugador()">Agregar Jugador</button></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  function guardarCambios(id) {
    const fila = document.querySelector(`tr[data-id="${id}"]`);
    const datos = {
      nombre: fila.cells[0].textContent,
      dias_asistencia: fila.cells[1].textContent,
      porcentaje_total: fila.cells[2].textContent,
      comportamiento: fila.cells[3].textContent,
    };

    axios.put(`/jugadores/${id}`, datos)
      .then(response => {
        console.log(response.data);
      })
      .catch(error => {
        console.error(error);
      });
  }

  function eliminarJugador(id) {
    axios.delete(`/jugadores/${id}`)
      .then(response => {
        console.log(response.data);
        document.querySelector(`tr[data-id="${id}"]`).remove();
      })
      .catch(error => {
        console.error(error);
      });
  }

  function agregarJugador() {
    const datos = {
      nombre: 'Nuevo Jugador',
      dias_asistencia: 0,
      porcentaje_total: 0,
      comportamiento: 'Buen comportamiento',
    };

    axios.post('/jugadores', datos)
      .then(response => {
        console.log(response.data);
        const jugador = response.data.jugador;

        const nuevaFila = document.createElement('tr');
        nuevaFila.dataset.id = jugador.id;
        nuevaFila.innerHTML = `
          <td contenteditable="true">${jugador.nombre}</td>
          <td contenteditable="true">${jugador.dias_asistencia}</td>
          <td contenteditable="true">${jugador.porcentaje_total}</td>
          <td contenteditable="true">${jugador.comportamiento}</td>
          <td>
            <button onclick="guardarCambios(${jugador.id})">Guardar</button>
            <button onclick="eliminarJugador(${jugador.id})">Eliminar</button>
          </td>
        `;

        document.querySelector('tbody').appendChild(nuevaFila);
      })
      .catch(error => {
        console.error(error);
      });
  }
</script>

</x-app>
