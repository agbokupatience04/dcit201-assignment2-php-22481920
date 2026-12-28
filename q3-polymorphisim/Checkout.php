<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf("Payment Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f", $method->getName(), $amount, $fee, $total);
}