<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 2

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Set today's date for testing food expiry
$today = "2026-12-28";

echo "QUESTION 2: INHERITANCE\n";
echo "======================\n";

// Create two food items
$food1 = new FoodItem("Milk", 25.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Bread", 15.00, "FD002", "2027-01-15");

// Create an electronic item
$electronic = new ElectronicItem("Television", 2500.00, "EL001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 4500.00, "SP001", 12, 256);

// Display food item summaries
echo "\nFOOD ITEMS\n";
echo "----------\n";

echo $food1->getSummary() . "\n";
echo "Is expired? ";
var_export($food1->isExpired($today));
echo "\n";

echo $food2->getSummary() . "\n";
echo "Is expired? ";
var_export($food2->isExpired($today));
echo "\n";

// Display electronic item summary
echo "\nELECTRONIC ITEM\n";
echo "---------------\n";

echo $electronic->getSummary() . "\n";

// Display smartphone summary
echo "\nSMARTPHONE\n";
echo "----------\n";

echo $phone->getSummary() . "\n";

// Test inherited discount method
echo "\nAPPLYING 10% DISCOUNT TO SMARTPHONE\n";

$phone->applyDiscount(10);

echo "New phone price: GHS " . $phone->getPrice() . "\n";
echo $phone->getSummary() . "\n";

// Test inheritance using instanceof
echo "\nINHERITANCE TESTS\n";
echo "-----------------\n";

echo "Is SmartPhone an ElectronicItem? ";
var_export($phone instanceof ElectronicItem);
echo "\n";

echo "Is SmartPhone a Product? ";
var_export($phone instanceof Product);
echo "\n";

// Display the immediate parent class
echo "SmartPhone's parent class: " . get_parent_class($phone) . "\n";