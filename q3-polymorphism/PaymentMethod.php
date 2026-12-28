<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 3

declare(strict_types=1);

// Defines the methods every payment type must provide.
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}