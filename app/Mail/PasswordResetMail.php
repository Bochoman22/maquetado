<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resetLink;

    public function __construct($resetLink)
    {
        $this->resetLink = $resetLink;
    }

    public function build()
    {
        // Usamos la vista en resources/views/Correos/password-reset.blade.php
        return $this->subject('Recuperación de Contraseña')
                    ->view('Correos.password-reset')
                    ->with(['resetLink' => $this->resetLink]);
    }
}
