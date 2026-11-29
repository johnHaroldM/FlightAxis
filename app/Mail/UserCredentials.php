<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Welcome email for an account created by an admin. It carries a one-time link for the user to set
 * their own password; no password is ever put in an email.
 */
class UserCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $setPasswordUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $setPasswordUrl)
    {
        $this->user = $user;
        $this->setPasswordUrl = $setPasswordUrl;
         Log::info('UserCredentials mailable created', [
        'to_email' => $user->email,
        'user_name' => $user->name
    ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Set up your account - ' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'Emails.UserCredentials',
            with: [
                'user' => $this->user,
                'setPasswordUrl' => $this->setPasswordUrl,
                'linkExpiresInMinutes' => config('auth.passwords.' . config('auth.defaults.passwords') . '.expire'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
