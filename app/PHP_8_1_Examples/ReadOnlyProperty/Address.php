<?php

declare(strict_types=1);

namespace App\PHP_8_1_Examples\ReadOnlyProperty;

readonly class Address
{
    public function __construct(
      public string $street,
      public string $city,
      public string $state,
      public string $postalCode,
      public string $country,
    ) {
    }

}