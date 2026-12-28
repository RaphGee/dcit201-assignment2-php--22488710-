<?php
declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

header('Content-Type: text/plain');

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-12-31");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-30");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2000, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date("Y-m-d");
echo PHP_EOL . "Today: $today" . PHP_EOL;
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . PHP_EOL;
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . PHP_EOL;

$phone->applyDiscount(10);
echo PHP_EOL . "After 10% discount:" . PHP_EOL;
echo $phone->getSummary() . PHP_EOL . PHP_EOL;

echo "SmartPhone instanceof Product? " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent" . PHP_EOL;
echo "Parent of $parent: " . get_parent_class($parent) . PHP_EOL;
