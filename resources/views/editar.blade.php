<form action="{{route('actualizar-jugador',['id'=>$jugador->id])}}" method="POST">
@csrf
    <label for="Ei">Entrada Izquierda</label>
    <input type="text" name="Ei" id="Ei" value="{{$jugador->Entrada_izquierda}}">
    <label for="Ed">Entrada Derecha</label>
    <input type="text" name="Ed" id="Ed" value="{{$jugador->Entrada_derecha}}">
    <label for="TE">Tiro en Estatico</label>
    <input type="text" name="TE" id="TE" value="{{$jugador->Tiro_en_estatico}}">
    <label for="Manejo">Manejo</label>
    <input type="text" name="Manejo" id="Manejo" value="{{$jugador->Manejo}}">
    <label for="Fisico">Fisico</label>
    <input type="text" name="Fisico" id="Fisico" value="{{$jugador->Fisico}}">
    <label for="Pase">Pase</label>
    <input type="text" name="Pase" id="Pase" value="{{$jugador->Pase}}">
    <label for="TD">Toma de Desicion</label>
    <input type="text" name="TD" id="TD" value="{{$jugador->Toma_desicion}}">
    <label for="Defensa">Defensa</label>
    <input type="text" name="Defensa" id="Defensa" value="{{$jugador->Defensa}}">

<button type="submit">Guardar</button>
</form>
