<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\EntrenamientoGeneral;

class CheckboxEstado extends Component
{
    public $form = [
        'tiempo_util_motor' => 0,
        'obs_tiempo_util' => '',

        'trato_amigos' => 0,
        'trato_respeto_normas' => 0,
        'trato_irrespetuoso' => 0,
        'obs_trato_jugadores' => '',

        'feedback_individual' => 0,
        'feedback_colectivo' => 0,
        'feedback_inmediato' => 0,
        'feedback_retardado' => 0,
        'obs_feedback' => '',

        'fase_calentamiento' => 0,
        'fase_principal' => 0,
        'fase_vuelta_calma' => 0,
        'obs_fases_entrenamiento' => '',
    ];

    public function cambiarEstado($campo)
    {
        $this->form[$campo] = ($this->form[$campo] + 2) % 3 - 1;
    }

    public function guardar()
    {
        // Busca el primer registro o crea uno si no existe
        $entrenamiento = EntrenamientoGeneral::first();
    
        if (!$entrenamiento) {
            // No existe, crea uno nuevo
            EntrenamientoGeneral::create($this->form);
        } else {
            // Existe, actualiza
            $entrenamiento->update($this->form);
        }
    
        session()->flash('status', 'Entrenamiento guardado correctamente.');
    }


    public function render()
    {
        return view('livewire.checkbox-estado');
    }
}
