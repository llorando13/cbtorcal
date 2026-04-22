<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jugador extends Model
{
    use HasFactory;
    
    // App\Models\Jugador.php

protected $fillable = [
    'dni',
    'tallaCamiseta',
    'tallaPantalon',
    'dorsal',
    'nameCamiseta',
    'camisetaLocal',
    'camisetaVisitante',
    'cubre',
    'pantalon',
    // puedes añadir más si en el futuro los usas
];


    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
    
    public function  users(){
        return $this->belongsToMany(User::class, 'users_players', 'jugadorId','userId');
    }
}
