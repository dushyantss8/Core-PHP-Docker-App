<?php

declare(strict_types=1);

use App\App;
use App\Container;

require __DIR__ . "/../vendor/autoload.php";

$container = new Container();

(new App($container))->boot();

// email init
$container->get(\App\Services\EmailService::class)->sendQueuedEmails();
