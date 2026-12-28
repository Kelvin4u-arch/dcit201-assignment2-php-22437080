<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $totalFees += $method->getFee(200);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . '-- Cases that should fail --' . PHP_EOL;
foreach (['12345', '1241234567', '02412345678'] as $number) {
    try {
        new MobileMoney(Network::Telecel, $number);
    } catch (InvalidArgumentException $e) {
        echo "$number: " . $e->getMessage() . PHP_EOL;
    }
}
