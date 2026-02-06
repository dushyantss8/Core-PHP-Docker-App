<?php

namespace App\Models;

use PDO;
use App\Model;
use App\Enums\InvoiceStatus;
use Doctrine\DBAL\ParameterType;

class Invoice extends Model
{

    /**
     * Return all invoices data
     *
     * @return array
     */
    public function all(): array
    {
        return $this->db->fetchAllAssociative(
            'SELECT id, invoice_number, amount, status FROM invoices'
        );
    }

    /**
     * Create new Invoice
     *
     * @param float $amount
     * @param int $userId
     * @return int
     */
    public function create(float $amount, int $userId): int
    {
        $this->db->insert('invoices', [
            'invoice_number' => rand(10000, 99999),
            'amount'  => $amount,
            'user_id' => $userId,
            'status' => rand(0, 3)
        ], [
            ParameterType::INTEGER,
            ParameterType::STRING,   // decimal/float → string for DB precision
            ParameterType::INTEGER,
            ParameterType::INTEGER,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Find Invoice details by ID
     *
     * @param int $invoiceId
     * @return array
     */
    public function find(int $invoiceId): array
    {
        $invoice = $this->db->fetchAssociative(
            'SELECT invoices.id, invoices.amount, users.full_name
         FROM invoices
         LEFT JOIN users ON invoices.user_id = users.id
         WHERE invoices.id = ?',
            [$invoiceId],
            [ParameterType::INTEGER]
        );

        return $invoice ?: [];
    }
}
