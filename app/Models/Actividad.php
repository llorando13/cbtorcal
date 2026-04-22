<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    protected $table = 'actividades';
    protected $fillable = [
        'nombre',
        'descripcion',
        'edad_min',
        'edad_max',
        'max_participantes',
        'activa',
    ];

    public function inscripciones()
    {
        return $this->belongsToMany(
            InscripcionSB::class,
            'actividad_inscripcion_sb',
            'actividad_id',
            'inscripcion_sb_id'
        );
    }

}

