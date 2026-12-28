<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod{
    public function getName(): string
    {
        return "Cash Payment";
    }
    public function getFee(float $amount): float
    {
        return 0.00;
    }
}