<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 3

declare(strict_types=1);

// Represents a bank transfer payment.
class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    // Returns the bank transfer payment method's name.
    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    // Bank transfers have a fixed fee of GHS 3.50.
    public function getFee(float $amount): float
    {
        return 3.50;
    }
}