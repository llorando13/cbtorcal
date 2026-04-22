<?php

namespace App\Mail;

use App\Models\Jugador;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmacionPedidoRopa extends Mailable
{
    use Queueable, SerializesModels;

    public $jugador;

    public function __construct($jugador)
    {
        $this->jugador = $jugador;
    }

    public function build()
    {
        return $this->subject('Confirmación de Pedido de Equipación')
                    ->view('emails.confirmacion_pedido');
    }
}

