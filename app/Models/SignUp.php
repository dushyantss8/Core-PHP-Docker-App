<?php

namespace App\Models;

use App\Model;

class SignUp extends Model
{
    public function __construct(
        protected User $userModel,
        protected Invoice $invoiceModel
    ) {
        parent::__construct();
    }

    /**
     * Method register
     *
     * @param array $userInfo [explicite description]
     * @param array $invoiceInfo [explicite description]
     *
     * @return int
     */
    public function register(array $userInfo, array $invoiceInfo): int
    {
        return $this->db->transactional(function () use ($userInfo, $invoiceInfo) {
            $userId = $this->userModel->create(
                $userInfo['email'],
                $userInfo['name']
            );

            $invoiceId = $this->invoiceModel->create(
                $invoiceInfo['amount'],
                $userId
            );

            return $invoiceId;
        });
    }
}
