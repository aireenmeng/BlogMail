<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewSubmissionToOwner extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;

    public function __construct($submission)
    {
        $this->submission = $submission;
    }

    public function build()
    {
        return $this->subject('New Blog Submission')
                    ->view('emails.newsubmission')
                    ->with([
                        'name' => $this->submission->name,
                        'email' => $this->submission->email,
                        'school' => $this->submission->school,
                    ]);
    }
}