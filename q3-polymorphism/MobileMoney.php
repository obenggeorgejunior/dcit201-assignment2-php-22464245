<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 3

declare(strict_types=1);

// Represents a mobile money payment.
class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // Ensure the phone number has exactly 10 digits and starts with 0.
        if (!preg_match('/^0[0-9]{9}$/', $this->phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits and start with 0."
            );
        }
    }

    // Returns the selected mobile money network and phone number.
    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    // Mobile money charges a 1% fee.
    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}