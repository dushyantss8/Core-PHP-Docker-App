<?php

namespace App\Services\Interfaces;

interface EmailServiceInterface
{
    /**
     * @param array $customer
     * @param string $template
     * @return void
     */
    public function send(array $customer, string $template): void;
}