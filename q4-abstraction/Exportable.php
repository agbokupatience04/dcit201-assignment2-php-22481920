<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 4 - Abstraction

interface Exportable{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}