<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use App\Entity\Invoice;
use Doctrine\ORM\ORMSetup;
use App\Entity\InvoiceItem;
use App\Enums\InvoiceStatus;
use Doctrine\ORM\EntityManager;
use Doctrine\DBAL\DriverManager;

require __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$config = ORMSetup::createAttributeMetadataConfiguration(
  paths: [__DIR__ . '/../src/Entity'],
  isDevMode: true,
);

$connection = DriverManager::getConnection([
  'host'     => $_ENV['DB_HOST'],
  'user'     => $_ENV['DB_USER'],
  'password' => $_ENV['DB_PASSWORD'],
  'dbname'   => $_ENV['DB_DATABASE'],
  'driver'   => $_ENV['DB_DRIVER'] ?? 'pdo_mysql',
]);

$entityManager = new EntityManager($connection, $config);

$items = [
  [
    'Item 1',
    1,
    15
  ],
  [
    'Item 2',
    2,
    20
  ],
  [
    'Item 3',
    3,
    13
  ]
];

$invoice = (new Invoice())
  ->setAmount(45)
  ->setInvoiceNumber('100')
  ->setStatus(InvoiceStatus::Pending)
  ->setCreatedAt(new DateTime());

foreach ($items as [$description, $quantity, $unitPrice]) {
  $item = (new InvoiceItem())
    ->setDescription($description)
    ->setQuantity($quantity)
    ->setUnitPrice($unitPrice);

  $invoice->addItem($item);
  $entityManager->persist($item);
}

// Save to DB
$entityManager->persist($invoice);
$entityManager->flush();

// Remove from DB
$entityManager->remove($invoice);
$entityManager->flush();

// Get unit of work size : -
echo $entityManager->getUnitOfWork()->size();

// Find an invoice
$invoice = $entityManager->find(Invoice::class, 8);
$invoice->setStatus(InvoiceStatus::Paid);

// Get items of the invoice
$item = $invoice->getItems()->first();
$item->setDescription('FUBAR');

$entityManager->flush();