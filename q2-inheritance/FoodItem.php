<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 2

declare(strict_types=1);

require_once 'Product.php';

// FoodItem inherits common properties and methods from Product
class FoodItem extends Product
{
    // Store the expiry date of the food item
    private string $expiryDate;

    // Initialize product information and expiry date
    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        // Initialize the inherited Product properties
        parent::__construct($name, $price, $sku);

        $this->expiryDate = $expiryDate;
    }

    // Check whether the food item has expired
    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    // Provide extra information for the inherited final summary method
    protected function getExtraDetails(): string
    {
        return ", Expiry Date: {$this->expiryDate}";
    }
 
}