<?php

declare(strict_types=1);

// Name: Agboku Patience
// Student ID: 22481920
// Question: 1 - Encapsulation

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";

echo "----------------------\n";
$record = new StudentRecord("22481920", "Patience Agboku");
echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n";


echo "\nADDING COURSE SCORES\n";

echo "DCIT 201: ";
var_dump($record->addScore("DCIT 201", 85.0));
echo "MATH 121: ";
var_dump($record->addScore("MATH 121", 78.0));
echo "STAT 111: ";
var_dump($record->addScore("STAT 111", 92.0));

echo "\nTESTING INVALID SCORES AND COURSES\n";

echo "Score above 100: ";
var_dump($record->addScore("DCIT 202", 105.0));
echo "Duplicate course: ";
var_dump($record->addScore("DCIT 201", 75.0));
echo "Invalid course code: ";
var_dump($record->addScore("dcit 203", 80.0));

echo "\nACADEMIC SUMMARY\n";

echo "Number of courses: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";
echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . "\n";
echo "MATH 121 Grade: " . $record->getGrade("MATH 121") . "\n";
echo "STAT 111 Grade: " . $record->getGrade("STAT 111") . "\n";
echo "Unregistered course Grade: " . $record->getGrade("DCIT 203") . "\n";

echo "\nTESTING EMPTY NAME\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: " . $error->getMessage() . "\n";
}

echo "\nTESTING PRIVATE PROPERTY\n";

try {
    echo $record->scores;
} catch (Error $error) {
    echo "Private scores cannot be accessed externally.\n";
}

echo "\nTESTING READONLY PROPERTY\n";

try {
    $record->studentId = "87654321";
} catch (Error $error) {
    echo "Student ID cannot be changed.\n";
}
