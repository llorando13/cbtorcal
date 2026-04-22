<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscripcionSB extends Model
{
    protected $table = 'inscripciones_sb';

    protected $fillable = [
        'email',
        'nombre_apellidos_jugador',
        'dni_jugador',
        'fecha_nacimiento',
        'nombre_responsable',
        'telefono_contacto',
        'ingreso',
    ];

    public function actividades()
    {
        return $this->belongsToMany(
            Actividad::class,
            'actividad_inscripcion_sb',
            'inscripcion_sb_id', // FK correcta
            'actividad_id'       // FK correcta
        );
    }
    public function estadisticaTiro()
{
    return $this->hasOne(EstadisticaTiroSb::class, 'inscripcion_id');
}

public function getTotalAciertosAttribute()
{
    return $this->p1 + $this->p2 + $this->p3 + $this->p4 + $this->p5;
}

public function getPorcentajeAttribute()
{
    return round(($this->total_aciertos / 15) * 100, 1);
}

}

