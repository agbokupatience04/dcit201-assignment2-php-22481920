<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod{
    public function __construct(private string $cardNumber) {
    }
    public function getName(): string
    {
        return "Card Payment (**" . substr($this->cardNumber, -4) . ")";
    }
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
