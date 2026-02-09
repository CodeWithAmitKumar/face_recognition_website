<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StudioCredentialsMail extends Mailable
{
    use SerializesModels;

    public $owner_name;
    public $studio_name;
    public $email;
    public $password;

    public function __construct($owner_name, $studio_name, $email, $password)
    {
        $this->owner_name = $owner_name;
        $this->studio_name = $studio_name;
        $this->email = $email;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Your Studio Account Credentials')
            ->view('emails.studio_credentials');
    }
}
