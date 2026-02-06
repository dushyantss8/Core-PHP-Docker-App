<?php

namespace App\Controllers;

use App\Attributes\Get;
use App\Models\Invoice;
use App\View;

readonly class InvoiceController
{

    #[Get('/invoices')]
    public function index(): View
    {
        $invoices = (new Invoice())->all();

        return View::make(
            'invoices/index',
            ['invoices' => $invoices]
        );
    }

    /**
     * Create InvoiceController Form
     * @return string
     */
    public function create(): string
    {
        return View::make('invoices/create');
    }

    /**
     * Persist InvoiceController in DB
     * @return void
     */
    public function store(): void
    {
        $amount = $_POST['amount'];
        var_dump($amount);
    }
}
