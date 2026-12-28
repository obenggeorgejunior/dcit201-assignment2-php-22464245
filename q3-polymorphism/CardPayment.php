<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 3

declare(strict_types=1);

// Represents a card payment.
class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        // Check that the card number contains only digits.
        if (!preg_match('/^[0-9]+$/', $this->cardNumber)) {
            throw new InvalidArgumentException(
                "Card number must contain digits only."
            );
        }
    }

    // Display only the last four digits for privacy.
    public function getName(): string
    {
        return "Card Payment (**** " . substr($this->cardNumber, -4) . ")";
    }

    // Card payments charge a 2.5% fee.
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}