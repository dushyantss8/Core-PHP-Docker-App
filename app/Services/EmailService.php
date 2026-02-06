<?php

namespace App\Services;

use App\Enums\EmailStatus;
use App\Models\Email;
use Symfony\Component\Mailer\MailerInterface;

class EmailService
{
    public function __construct(
      protected Email $emailModel,
      protected MailerInterface $mailer
    ) {
    }

    public function sendQueuedEmails(): void
    {
        $emails = $this->emailModel->getEmailsByStatus(EmailStatus::Queue);

        foreach ($emails as $email) {
            $meta = json_decode($email->meta, true);

            $message = (new \Symfony\Component\Mime\Email())
                ->from($meta['from']['email'])
                ->to($meta['to']['email'])
                ->subject($email->subject)
                ->text($email->text_body)
                ->html($email->html_body);

            $this->mailer->send($message);

            $this->emailModel->markEmailSent($email->id);
        }
    }
}