<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmacionRegistro extends Mailable
{
    use Queueable, SerializesModels;

    public $usuario;
    public $jugadores;

    public function __construct($usuario, $jugadores)
    {
        $this->usuario = $usuario;
        $this->jugadores = $jugadores;
    }

    public function build()
    {
        return $this->subject('Confirmación de Preinscripción')
                    ->markdown('emails.confirmacion-registro');
    }
}
