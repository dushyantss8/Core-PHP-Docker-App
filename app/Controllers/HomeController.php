<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;
use App\Enums\HttpMethod;
use App\View;
use App\Attributes\Get;
use App\Models\{
    Invoice,
    SignUp,
    User
};

class HomeController
{

    #[Get(path: '/')]
    #[Route('/home', HttpMethod::Head)]
    public function index(): View
    {
        // New user details
        $email = 'Brienne@mailinator.com';
        $name = 'Brienne';
        $amount = 2000;

        $userModel = new User();
        $invoiceModel = new Invoice();

        $invoiceId = (new SignUp($userModel, $invoiceModel))->register(
            [
                'email' => $email,
                'name' => $name
            ],
            [
                'amount' => $amount
            ]
        );

        return View::make('index', ['invoice' => $invoiceModel->find($invoiceId)]);
    }

    /**
     * Download file
     *
     * @return string
     */
    public function download(): string
    {
        return "Download Page";
    }

    /**
     * Upload file function
     *
     * @return string
     */
    public function upload(): string
    {
        return "Upload Page";
    }
}
