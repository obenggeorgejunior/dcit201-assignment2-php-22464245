<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 2

declare(strict_types=1);

// Parent class containing common product information
class Product
{
    // Constructor property promotion initializes the product properties
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // Return the product SKU
    final public function getSku(): string
    {
        return $this->sku;
    }

    // Return the product price
    final public function getPrice(): float
    {
        return $this->price;
    }

    // Build the product summary, including extra details from child classes
    final public function getSummary(): string
    {
        return "Product: {$this->name}, Price: GHS {$this->price}, SKU: {$this->sku}"
            . $this->getExtraDetails();
    }

    // Allow child classes to provide additional information
    protected function getExtraDetails(): string
    {
        return "";
    }

    // Apply a percentage discount to the product price
    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * ($percent / 100);
    }
}