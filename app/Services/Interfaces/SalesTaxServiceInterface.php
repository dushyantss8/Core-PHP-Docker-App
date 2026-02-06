<?php

namespace App\Services\Interfaces;

interface SalesTaxServiceInterface
{
    /**
     * @param float $amount
     * @param array $customer
     * @return float
     */
    public function calculate(float $amount, array $customer): float;
}