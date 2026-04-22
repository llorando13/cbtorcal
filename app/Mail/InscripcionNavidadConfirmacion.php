<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\InscripcionNavidad;

class InscripcionNavidadConfirmacion extends Mailable
{
    use Queueable, SerializesModels;

    public $inscripcion;

    public function __construct(InscripcionNavidad $inscripcion)
    {
        $this->inscripcion = $inscripcion;
    }

    public function build()
    {
        return $this->subject('Confirmación Inscripción Campus Navidad 🎄')
                    ->view('emails.inscripcion_navidad');
    }
}
