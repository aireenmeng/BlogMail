<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Submission;

class ReplyToSubmitter extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;
    public $replyMessage;
    public $qrPng;

    public function __construct(Submission $submission, $replyMessage, $qrPng)
    {
        $this->submission = $submission;
        $this->replyMessage = $replyMessage;
        $this->qrPng = $qrPng;
    }

    public function build()
    {
        // attach QR image binary
        return $this->subject('Reply from Blogmail')
                    ->markdown('emails.reply')
                    ->with([
                        'submission' => $this->submission,
                        'replyMessage' => $this->replyMessage,
                    ])
                    ->attachData($this->qrPng, 'qrcode.png', [
                        'mime' => 'image/png',
                    ]);
    }
}