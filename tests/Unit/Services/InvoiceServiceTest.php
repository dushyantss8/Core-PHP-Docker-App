<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\EmailService;
use PHPUnit\Framework\TestCase;
use App\Services\InvoiceService;
use App\Services\SalesTaxService;
use App\Services\PaymentGatewayService;
use Random\RandomException;

class InvoiceServiceTest extends TestCase
{
    /**
     * @test
     * @return void
     * @throws RandomException
     */
    public function itProcessesInvoice(): void
    {
        $salesTaxServiceMock = $this->createMock(SalesTaxService::class);
        $paymentGatewayServiceMock  = $this->createMock(PaymentGatewayService::class);
        $emailServiceMock    = $this->createMock(EmailService::class);

        $paymentGatewayServiceMock->method('charge')->willReturn(true);

        $invoiceService = new InvoiceService(
            $salesTaxServiceMock,
            $paymentGatewayServiceMock,
            $emailServiceMock
        );

        $result = $invoiceService->process(
            ['name' => 'John Doe'],
            120
        );

        $this->assertTrue($result);
    }

    /**
     * @test
     * @return void
     * @throws RandomException
     */
    public function itSendsReceiptEmailWhenInvoiceIsProcessed(): void
    {
        $salesTaxServiceMock = $this->createMock(SalesTaxService::class);
        $paymentGatewayServiceMock  = $this->createMock(PaymentGatewayService::class);
        $emailServiceMock    = $this->createMock(EmailService::class);

        $paymentGatewayServiceMock->method('charge')->willReturn(true);

        $emailServiceMock
            ->expects($this->once())
            ->method('send')
            ->with(['name' => 'Jon Snow'], 'receipt');

        $invoiceService = new InvoiceService(
            $salesTaxServiceMock,
            $paymentGatewayServiceMock,
            $emailServiceMock
        );

        $result = $invoiceService->process(
            ['name' => 'Jon Snow'],
            120
        );

        $this->assertTrue($result);
    }
}