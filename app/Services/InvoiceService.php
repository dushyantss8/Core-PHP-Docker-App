<?php

namespace App\Services;

use App\Services\Interfaces\EmailServiceInterface;
use App\Services\Interfaces\PaymentGatewayServiceInterface;
use App\Services\Interfaces\SalesTaxServiceInterface;
use Random\RandomException;

class InvoiceService
{

    /**
     * Class Constructure with Dependency Injection
     *
     * @param SalesTaxServiceInterface $salesTaxService
     * @param PaymentGatewayServiceInterface $paymentGatewayServiceInterface
     * @param EmailServiceInterface $emailService
     */
    public function __construct(
      protected SalesTaxServiceInterface $salesTaxServiceInterface,
      protected PaymentGatewayServiceInterface $paymentGatewayServiceInterface,
      protected EmailServiceInterface $emailServiceInterface
    ) {

    }

    /**
     * Processes an invoice
     *
     * @param array $customer
     * @param float $amount
     * @return bool
     * @throws RandomException
     */
    public function process(array $customer, float $amount): bool
    {
        $tax = $this->salesTaxServiceInterface->calculate($amount, $customer);

        $charged = $this->paymentGatewayServiceInterface->charge($customer, $amount, $tax);

        if (! $charged) {
            return false;
        }

        $this->emailServiceInterface->send($customer, 'receipt');

        echo "Invoice processed successfully!";

        return true;
    }
}