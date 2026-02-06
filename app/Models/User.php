<?php

namespace App\Models;

use App\Model;
use Doctrine\DBAL\ParameterType;

class User extends Model
{
    /**
     * Create new user
     *
     * @param string $email
     * @param string $name
     * @param bool $isActive
     * @return int
     */
    public function create(string $email, string $name, bool $isActive = true): int
    {
        $this->db->insert('users', [
            'email'      => $email,
            'full_name'  => $name,
            'is_active'  => $isActive ? 1 : 0,
            'created_at' => (new \DateTime())->format('Y-m-d H:i:s'),
        ], [
            ParameterType::STRING,
            ParameterType::STRING,
            ParameterType::INTEGER, // boolean as tinyint
            ParameterType::STRING,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
