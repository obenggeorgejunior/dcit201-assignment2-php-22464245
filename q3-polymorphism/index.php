<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 3

declare(strict_types=1);

// Load the files containing the payment classes and interface.
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

// Processes a payment using any class that implements PaymentMethod.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . PHP_EOL
        . "Amount: GHS " . number_format($amount, 2) . PHP_EOL
        . "Fee: GHS " . number_format($fee, 2) . PHP_EOL
        . "Total: GHS " . number_format($total, 2) . PHP_EOL;
}

// Create one example of each payment method.
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "QUESTION 3: POLYMORPHISM" . PHP_EOL;
echo "========================" . PHP_EOL . PHP_EOL;

// Process each payment method using the same checkout function.
foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo "------------------------" . PHP_EOL;

    // Add the fee from each payment method to the total fees.
    $totalFees += $payment->getFee($amount);
}

echo "TOTAL FEES FROM ALL PAYMENT METHODS" . PHP_EOL;
echo "GHS " . number_format($totalFees, 2) . PHP_EOL;

// Test an invalid mobile money phone number.
echo PHP_EOL . "TESTING INVALID PHONE NUMBER" . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}