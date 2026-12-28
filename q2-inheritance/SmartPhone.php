<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 2

declare(strict_types=1);

require_once 'ElectronicItem.php';

// SmartPhone inherits from ElectronicItem
class SmartPhone extends ElectronicItem
{
    // Store the phone's storage capacity in GB
    private int $storageGB;

    // Initialize smartphone details
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        // Initialize the properties inherited from ElectronicItem
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->storageGB = $storageGB;
    }

    // Add storage information to the inherited product summary
    protected function getExtraDetails(): string
    {
        return parent::getExtraDetails()
            . ", Storage: {$this->storageGB}GB";
    }
}