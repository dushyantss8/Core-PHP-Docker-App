<?php

namespace App\Models;

use App\Enums\EmailStatus;
use App\Model;
use Doctrine\DBAL\ParameterType;
use Symfony\Component\Mime\Address;

class Email extends Model
{
    /**
     * Method queue
     *
     * @param Address $to [explicite description]
     * @param Address $from [explicite description]
     * @param string $subject [explicite description]
     * @param string $textBody [explicite description]
     * @param string $htmlBody [explicite description]
     *
     * @return void
     */
    public function queue(
        Address $to,
        Address $from,
        string $subject,
        string $textBody,
        string $htmlBody
    ): void {
        $this->db->insert('emails', [
            'subject'     => $subject,
            'text_body'   => $textBody,
            'html_body'   => $htmlBody,
            'meta'        => json_encode([
                'to'   => ['email' => $to->getAddress(), 'name' => $to->getName()],
                'from' => ['email' => $from->getAddress(), 'name' => $from->getName()],
            ], JSON_THROW_ON_ERROR),
            'status'      => EmailStatus::Queue->value,
            'created_at'  => (new \DateTime())->format('Y-m-d H:i:s'),
        ], [
            ParameterType::STRING,
            ParameterType::STRING,
            ParameterType::STRING,
            ParameterType::STRING, // JSON
            ParameterType::STRING,
            ParameterType::STRING,
        ]);
    }

    /**
     * Method getEmailsByStatus
     *
     * @param EmailStatus $status [explicite description]
     *
     * @return array
     */
    public function getEmailsByStatus(EmailStatus $status): array
    {
        return $this->db->fetchAllAssociative(
            'SELECT * FROM emails WHERE status = ?',
            [$status->value],
            [ParameterType::STRING]
        );
    }

    /**
     * Method markEmailSent
     *
     * @param int $id [explicite description]
     *
     * @return void
     */
    public function markEmailSent(int $id): void
    {
        $this->db->update(
            'emails',
            [
                'status'  => EmailStatus::Sent->value,
                'sent_at' => (new \DateTime())->format('Y-m-d H:i:s'),
            ],
            ['id' => $id],
            [
                ParameterType::STRING,
                ParameterType::STRING,
            ],
            [ParameterType::INTEGER]
        );
    }
}
