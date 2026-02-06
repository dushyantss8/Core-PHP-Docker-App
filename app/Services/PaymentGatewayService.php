<?php

namespace App\Services;

use Random\RandomException;
use App\Services\Interfaces\PaymentGatewayServiceInterface;

class PaymentGatewayService implements PaymentGatewayServiceInterface
{
    /**
     * Charges the customer by amount.
     *
     * @param array $customer
     * @param float $amount
     * @param float $tax
     * @return bool
     * @throws RandomException
     */
    public function charge(array $customer, float $amount, float $tax): bool
    {
//        sleep(1);
//        return (bool) random_int(0, 1);
        return 1;
    }
}