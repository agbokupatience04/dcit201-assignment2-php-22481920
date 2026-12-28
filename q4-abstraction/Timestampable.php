<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 4 - Abstraction

trait Timestampable{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}