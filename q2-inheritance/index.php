<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 18.5, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 12);
$phone = new SmartPhone('TECNO Spark', 1800, 'PH-001', 12, 128);

echo '-- Summaries --' . PHP_EOL;
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-27';
echo PHP_EOL . "-- Expiry check on $today --" . PHP_EOL;
foreach (['FD-001' => $rice, 'FD-002' => $milk] as $code => $food) {
    echo "$code: " . ($food->isExpired($today) ? 'expired' : 'not expired') . PHP_EOL;
}

echo PHP_EOL . '-- 10% discount on the phone --' . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo 'SKU: ' . $phone->getSku() . ', price: ' . number_format($phone->getPrice(), 2) . PHP_EOL;

echo PHP_EOL . '-- Class relationships --' . PHP_EOL;
echo 'Phone instanceof Product: ' . var_export($phone instanceof Product, true) . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . PHP_EOL;

echo PHP_EOL . '-- Cases that should fail --' . PHP_EOL;
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo '150% discount: ' . $e->getMessage() . PHP_EOL;
}

try {
    $product = new Product('Notebook', 10, 'ST-001');
    echo $product->sku;
} catch (Error $e) {
    echo 'Reading $sku: ' . $e->getMessage() . PHP_EOL;
}
