<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$food1 = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-12-01');
$food2 = new FoodItem('Milk 1L', 18.50, 'FD-002', '2027-06-30');
$electronic = new ElectronicItem('Bluetooth Speaker', 250.00, 'EL-001', 12);
$phone = new SmartPhone('Samsung Galaxy', 3500.00, 'PH-001', 24, 256);

echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

$today = '2026-12-28';
echo PHP_EOL . "Is first food item expired? " . ($food1->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo "Is second food item expired? " . ($food2->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

echo PHP_EOL . "Phone before discount: " . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "Is SmartPhone a Product? " . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo "SmartPhone parent class: " . get_parent_class($phone) . PHP_EOL;
