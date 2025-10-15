<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;


    protected $otp;
    protected $name;
    protected $email;


    public function __construct($otp, $name, $email)
    {
        $this->otp = $otp;
        $this->name = $name;
        $this->email = $email;
    }

    public function build(): OtpMail
    {
        $siteDomain = request()->getHost();
        
        return $this
            //->from('donotreply@' . $siteDomain) 2025-04-16 Eddy: change to config at .env later
            ->from(env('MAIL_FROM_ADDRESS', 'donotreply@ysd.hk'))
            ->subject('System Admin Sign-In')
            ->view('emails.otp', ['otp' => $this->otp, 'name' => $this->name, 'email' => $this->email]);
    }
}
