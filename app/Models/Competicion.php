<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competicion extends Model
{
    use HasFactory;
    
    protected $table = 'competiciones';
    
    protected $fillable = [
        // A. Medios tácticos colectivos básicos individuales
        'tti_def',
        'ttc_def',
        'tti_atq',
        'ttc_atq',
        'obs_medios_tacticos_individuales',

        // B. Medios tácticos colectivos complejos - Defensa
        'defensa_individual',
        'defensa_zonal',
        'defensa_mixta',
        'defensa_presionante',

        // B. Medios tácticos colectivos complejos - Ataque
        'contra_individual',
        'contra_zona',
        'contra_mixta',
        'contra_presion',
        'obs_medios_tacticos_complejos',

        // C. Feedback
        'feedback_individual',
        'feedback_colectivo',
        'feedback_inmediato',
        'feedback_retardado',
        'obs_feedback',

        // D. Fases del entrenamiento
        'fase_calentamiento',
        'fase_principal',
        'fase_vuelta_calma',
        'obs_fases_entrenamiento',
    ];
}
