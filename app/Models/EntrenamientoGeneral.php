<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntrenamientoGeneral extends Model
{
    protected $table = 'entrenamiento_generales';
    
    protected $fillable = [
        'tiempo_util_motor',
        'obs_tiempo_util',
        'trato_amigos',
        'trato_respeto_normas',
        'trato_irrespetuoso',
        'obs_trato_jugadores',
        'feedback_individual',
        'feedback_colectivo',
        'feedback_inmediato',
        'feedback_retardado',
        'obs_feedback',
        'fase_calentamiento',
        'fase_principal',
        'fase_vuelta_calma',
        'obs_fases_entrenamiento',
    ];
}
