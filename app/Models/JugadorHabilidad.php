<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JugadorHabilidad extends Model
{
    use HasFactory;
    protected $fillable = [
        'Entrada_izquierda',
        'Entrada_derecha',
        'Tiro_en_estatico',
        'Manejo',
        'Fisico',
        'Pase',
        'Toma_desicion',
        'Defensa',
        'Nota_Media', // Agrega el nuevo campo aquí
    ];

    public function asistencias(){
        return $this->hasMany(Asistencia::class);
    }

    public function player(){
        return $this->belongsTo(Player::class);
    }

    public function jugador()
    {
        return $this->belongsTo(Jugador::class, 'jugador_id');
    }

}
