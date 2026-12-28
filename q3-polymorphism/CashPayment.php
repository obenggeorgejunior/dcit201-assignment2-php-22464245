<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 3

declare(strict_types=1);

// Represents a cash payment.
class CashPayment implements PaymentMethod
{
    // Returns the payment method's name.
    public function getName(): string
    {
        return "Cash Payment";
    }

    // Cash payments do not attract any fee.
    public function getFee(float $amount): float
    {
        return 0.0;
    }
}