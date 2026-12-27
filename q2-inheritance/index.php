<?php
// Name: Osei Derrick Mensah | Student ID: 22484814 | Question 2
declare(strict_types=1);

require __DIR__ . '/Products.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-15");
$tv = new ElectronicItem("LED TV 43in", 2500, "EL-001", 24);
$phone = new SmartPhone("Galaxy A15", 1800, "SP-001", 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = "2026-12-27";
echo "\nRice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

$phone->applyDiscount(10);
echo "\nAfter 10% discount:\n" . $phone->getSummary() . "\n";

echo "\nPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "\n" . $e->getMessage() . "\n";
}