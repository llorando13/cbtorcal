<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscripcionNavidad extends Model
{
    use HasFactory;
    protected $table = 'inscripciones_navidad';

    protected $fillable = [
        'email',
        'nombre_apellidos_jugador',
        'dni_jugador',
        'fecha_nacimiento',
        'nombre_responsable',
        'telefono_contacto',
        'turnos',
        'ingreso',
    ];
}

