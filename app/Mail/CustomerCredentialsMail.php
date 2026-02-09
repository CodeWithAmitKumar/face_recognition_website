<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customer_name;
    public $email;
    public $password;
    public $studio_name;

    /**
     * Create a new message instance.
     */
    public function __construct(
        $customer_name,
        $email,
        $password,
        $studio_name
    ) {
        $this->customer_name = $customer_name;
        $this->email         = $email;
        $this->password      = $password;
        $this->studio_name   = $studio_name;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject('Your Photo Album Account - ' . $this->studio_name)
            ->view('emails.customer_credentials');
    }
}
