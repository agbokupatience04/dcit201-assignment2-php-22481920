<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 4 - Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(" | ", $columns) . " |";
        $separator = array_fill(0, count($columns), "---");
        $header .= "\n| " . implode(" | ", $separator) . " |";
        return $header;
    }
    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }
    public function getFileExtension(): string
    {
        return "md";
    }
}