<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 4 - Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }
    $filePath = 'output/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));
    return $filePath;
}

$rows = [
    [
        'Name' => 'Patience',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Name' => 'John',
        'Course' => 'MATH 121',
        'Score' => 78
    ],
    [
        'Name' => 'Mary',
        'Course' => 'STAT 111',
        'Score' => 92
    ]
];

$date = date('Y-m-d');

$csvExporter = new CsvExporter('Student Academic Report', $date);

$markdownExporter = new MarkdownExporter('Student Academic Report', $date);

echo "REPORT EXPORT SYSTEM\n";
echo "====================\n";

echo "\nCSV REPORT\n";
echo $csvExporter->export($rows) . "\n";

echo "\nMARKDOWN REPORT\n";
echo $markdownExporter->export($rows) . "\n";

echo "\nSAVING REPORTS\n";

echo "CSV saved to: ";
echo saveReport($csvExporter, $rows, 'student-report') . "\n";

echo "Markdown saved to: ";
echo saveReport($markdownExporter, $rows, 'student-report') . "\n";

echo "\nTESTING ABSTRACT CLASS\n";

try {
    $report = new ReportExporter('Test Report', $date);
} catch (Error $error) {
    echo "Abstract class cannot be instantiated.\n";
}