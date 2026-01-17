<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SimpleTestMail extends Mailable
{
    use Queueable;
    
    /**
     * User data as an array (not a model)
     * 
     * @var array
     */
    public $userData;
    
    /**
     * The type of email
     * 
     * @var string
     */
    public $type;
    
    /**
     * Any additional message
     * 
     * @var string|null
     */
    public $additionalMessage;
    
    /**
     * Create a new message instance.
     */
    public function __construct(array $userData, string $type, string $additionalMessage = null)
    {
        $this->userData = $userData;
        $this->type = $type;
        $this->additionalMessage = $additionalMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'approval' => 'New Alumni Registration Requires Approval',
            'approved' => 'Your Alumni Registration Has Been Approved',
            'rejected' => 'Your Alumni Registration Status Update',
            default => 'Alumni Portal Notification',
        };
        
        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.simple-test',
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
