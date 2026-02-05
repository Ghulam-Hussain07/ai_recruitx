<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InterviewInviteMail extends Mailable
{
    use Queueable, SerializesModels;
    public $applicant;
    public $job;
    public $slots;

    public function __construct($applicant, $job, $slots = [])
    {
        $this->applicant = $applicant;
        $this->job = $job;
        $this->slots = $slots;
    }

    public function build()
    {
        return $this->subject('Interview Invitation — ' . $this->job->title)
                    ->markdown('emails.interview_invite')
                    ->with([
                        'applicant' => $this->applicant,
                        'job' => $this->job,
                        'slots' => $this->slots,
                    ]);
    }
}
