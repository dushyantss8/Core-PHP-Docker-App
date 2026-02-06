<?php

namespace App\Services;

use App\Services\Interfaces\SalesTaxServiceInterface;

class SalesTaxService implements SalesTaxServiceInterface
{
    /**
     * Calculates sales tax
     *
     * @param float $amount
     * @param array $customer
     * @return float
     */
    public function calculate(float $amount, array $customer): float
    {
//        sleep(1);
        return $amount * 0.1;
    }
}