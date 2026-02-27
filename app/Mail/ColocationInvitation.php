<?php

namespace App\Mail;

use App\Models\Colocation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ColocationInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public $colocation;
    public $token;

    public function __construct(Colocation $colocation, $token = null)
    {
        $this->colocation = $colocation;
        $this->token = $token;
    }

    public function build()
    {
        return $this->subject('You are invited to join ' . $this->colocation->name)
                    ->view('emails.invitation');
    }
}