<?php

namespace App\Attributes;

use Attribute;
use App\Enums\HttpMethod;
use App\Interfaces\RouteInterface;

#[Attribute(Attribute::TARGET_METHOD)]
class Route implements RouteInterface
{
    public function __construct(
      public string $path,
      public HttpMethod $method = HttpMethod::Get
    ) {
    }
}