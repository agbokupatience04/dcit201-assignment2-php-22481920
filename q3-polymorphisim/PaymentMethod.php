<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 3 - Polymorphism

interface PaymentMethod{
    public function getName(): string;
    public function getFee(float $amount): float;
}
