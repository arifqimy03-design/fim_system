<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserAccountApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $approvedUser;
    public string $loginUrl;

    public function __construct(User $approvedUser)
    {
        $this->approvedUser = $approvedUser;
        $this->loginUrl = route('login');
    }

    public function build(): self
    {
        return $this
            ->subject('FIM System – Account Approved')
            ->view('emails.user-account-approved');
    }
}