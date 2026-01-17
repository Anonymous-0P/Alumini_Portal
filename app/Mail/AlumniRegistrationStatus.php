<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AlumniRegistrationStatus extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * The user data.
     *
     * @var array
     */
    public $user;

    /**
     * The status of the registration (approved/rejected).
     *
     * @var string
     */
    public $status;

    /**
     * Any additional message.
     *
     * @var string|null
     */
    public $additionalMessage;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\User|array  $user
     * @param  string  $status
     * @param  string|null  $additionalMessage
     * @return void
     */
    public function __construct($user, string $status, string $additionalMessage = null)
    {
        // Convert User model to array if needed
        if ($user instanceof User) {
            $this->user = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'usn' => $user->usn,
                'graduation_year' => $user->graduation_year,
                'department' => $user->department ? $user->department->name : null,
                'status' => $user->status,
                'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
            ];
        } else {
            $this->user = $user;
        }
        
        $this->status = $status;
        $this->additionalMessage = $additionalMessage;
        
        \Log::info('AlumniRegistrationStatus mailable created', [
            'user' => $this->user,
            'status' => $this->status
        ]);
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        $subject = $this->status === 'approved' 
            ? 'Your Alumni Registration Has Been Approved' 
            : 'Your Alumni Registration Status Update';
            
        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.alumni-registration-status',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
