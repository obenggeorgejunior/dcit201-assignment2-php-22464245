<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 2

declare(strict_types=1);

require_once 'Product.php';

// ElectronicItem inherits common properties and methods from Product
class ElectronicItem extends Product
{
    // Store the warranty period in months
    protected int $warrantyMonths;

    // Initialize product information and warranty period
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        // Initialize the inherited Product properties
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    // Add warranty information to the product summary
    protected function getExtraDetails(): string
    {
        return ", Warranty: {$this->warrantyMonths} months";
    }
}