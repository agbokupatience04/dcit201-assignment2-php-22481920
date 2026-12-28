<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 2 - Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCT RECORDS\n";
echo "===========================\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-06-30");

$food2 = new FoodItem("Milk Powder 1kg", 85.00, "FD-002", "2027-12-31");

echo "\nFOOD ITEMS\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "\nEXPIRY CHECK\n";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

echo "\nELECTRONIC ITEMS\n";

$electronic = new ElectronicItem("Samsung Smart TV", 2500.00, "EL-001", 12);

$phone = new SmartPhone("Samsung Galaxy A55", 3500.00, "EL-002", 24, 256);

echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nSMARTPHONE DISCOUNT\n";

echo "Before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECK\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone direct parent class: ";
echo get_parent_class($phone) . "\n";


