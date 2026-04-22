<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\InscripcionSB;

class ConfirmacionInscripcionSB extends Mailable
{
    use Queueable, SerializesModels;

    public $inscripcion;
    public $actividadesSeleccionadas;

    public function __construct(InscripcionSB $inscripcion)
    {
        $this->inscripcion = $inscripcion;

        // Obtener actividades agrupadas por categoría
        $this->actividadesSeleccionadas = $inscripcion->actividades()
            ->orderBy('categoria')
            ->get()
            ->groupBy('categoria');
    }

    public function build()
    {
        return $this->from('info@cbtorcal.es', 'CB Torcal')
                    ->subject('Confirmación de inscripción Semana Blanca')
                    ->view('emails.confirmacion_inscripcion_sb');
    }
}
