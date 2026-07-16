<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrganizationSignupOtp extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        protected string $otp,
        protected ?string $organizationName = null
    ) {
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject('Your Fashion Platform Verification Code')
            ->view('emails.organization-otp')
            ->with([
                'otp' => $this->otp,
                'organizationName' => $this->organizationName,
            ]);
    }
}

