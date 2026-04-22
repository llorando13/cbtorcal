<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Competicion;

class Competiciones extends Component
{
     public $form = [
        // A. Medios tácticos colectivos básicos individuales
        'tti_def' => 0,
        'ttc_def' => '',
        'tti_atq' => 0,
        'ttc_atq' => '',
        'obs_medios_tacticos_individuales' => '',

        // B. Medios tácticos colectivos complejos - Defensa
        'defensa_individual' => 0,
        'defensa_zonal' => 0,
        'defensa_mixta' => 0,
        'defensa_presionante' => 0,

        // B. Medios tácticos colectivos complejos - Ataque
        'contra_individual' => 0,
        'contra_zona' => 0,
        'contra_mixta' => 0,
        'contra_presion' => 0,
        'obs_medios_tacticos_complejos' => '',

        // C. Feedback
        'feedback_individual' => 0,
        'feedback_colectivo' => 0,
        'feedback_inmediato' => 0,
        'feedback_retardado' => 0,
        'obs_feedback' => '',

        // D. Fases del entrenamiento
        'fase_calentamiento' => 0,
        'fase_principal' => 0,
        'fase_vuelta_calma' => 0,
        'obs_fases_entrenamiento' => '',
    ];

    public function cambiarEstado($campo)
    {
        // Cicla entre -1, 0 y 1
        $this->form[$campo] = ($this->form[$campo] + 2) % 3 - 1;
    }

    public function guardar()
    {
        // Busca el primer registro o crea uno si no existe
        $competicion = Competicion::first();

        if (!$competicion) {
            Competicion::create($this->form);
        } else {
            $competicion->update($this->form);
        }

        session()->flash('status', 'Competición guardada correctamente.');
    }

    public function render()
    {
        return view('livewire.competiciones');
    }
}
