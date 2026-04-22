<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
        {
            return $this->subject($this->data['asunto'])  // Asunto personalizado
                        ->from('info@cbtorcal.es', 'CB Torcal')  // Remitente fijo
                        ->replyTo($this->data['correo'], $this->data['nombre'])  // Dirección de respuesta
                        ->view('emails.contacto');  // Vista del cuerpo del correo
        }

}
