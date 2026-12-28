<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 3 - Polymorphism

require_once 'Network.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

echo "CAMPUS SHOP PAYMENT CHECKOUT\n";
echo "============================\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];
$amount = 200.00;

echo "\nPAYMENT DETAILS\n";

$totalFees = 0.00;
foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "\nTOTAL FEES COLLECTED: GHS ";
echo number_format($totalFees, 2) . "\n";

echo "\nTESTING INVALID MOBILE MONEY NUMBER\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");

    echo "Invalid phone number accepted.\n";

} catch (InvalidArgumentException $error) {
    echo "Invalid phone number rejected: ";
    echo $error->getMessage() . "\n";
}
