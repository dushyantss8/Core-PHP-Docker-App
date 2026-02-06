<?php

declare(strict_types=1);

namespace App\Models;

use App\PHP_8_1_Examples\Enums\PaymentStatus;

class Payment
{
    private PaymentStatus $status;

    public function updateStatus(
        PaymentStatus $status
    ) {
        $this->status = $status;

        return $this;
    }

    public function status(): PaymentStatus
    {
        return $this->status;
    }

}