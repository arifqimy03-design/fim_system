<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserRegistrationApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $newUser;
    public string $approveUrl;
    public string $rejectUrl;

    public function __construct(User $newUser)
    {
        $this->newUser = $newUser;
        $this->approveUrl = route('registration.decision', [
            'token' => $newUser->approval_token,
            'decision' => 'approve',
        ]);
        $this->rejectUrl = route('registration.decision', [
            'token' => $newUser->approval_token,
            'decision' => 'reject',
        ]);
    }

    public function build(): self
    {
        return $this
            ->subject('New User Registration – Approval Required')
            ->view('emails.admin-user-approval');
    }
}