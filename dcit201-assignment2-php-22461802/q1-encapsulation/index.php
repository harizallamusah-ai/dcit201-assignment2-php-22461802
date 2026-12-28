<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22461802', 'Musah Harizalla Bansua');

echo "Student: " . $record->getName() . PHP_EOL;
echo "Student ID: " . $record->studentId . PHP_EOL . PHP_EOL;

echo "Adding scores:" . PHP_EOL;
var_dump($record->addScore('DCIT 201', 85.0));
var_dump($record->addScore('MATH 121', 76.0));
var_dump($record->addScore('STAT 111', 68.0));

echo PHP_EOL . "Rejected entries:" . PHP_EOL;
var_dump($record->addScore('DCIT 202', 105.0)); // Above 100
var_dump($record->addScore('DCIT 201', 90.0));  // Duplicate
var_dump($record->addScore('dcit201', 70.0));   // Bad course-code format

echo PHP_EOL . "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
echo "DCIT 201 grade: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "MATH 121 grade: " . $record->getGrade('MATH 121') . PHP_EOL;
echo "Unknown course grade: " . $record->getGrade('DCIT 299') . PHP_EOL;

echo PHP_EOL . "Testing empty name:" . PHP_EOL;
try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Caught: " . $error->getMessage() . PHP_EOL;
}

echo PHP_EOL . "Testing private scores:" . PHP_EOL;
try {
    // This intentionally attempts to access a private property.
    var_dump($record->scores);
} catch (Error $error) {
    echo "Caught: " . $error->getMessage() . PHP_EOL;
}

echo PHP_EOL . "Testing readonly student ID:" . PHP_EOL;
try {
    // This intentionally attempts to change a readonly property.
    $record->studentId = '12345678';
} catch (Error $error) {
    echo "Caught: " . $error->getMessage() . PHP_EOL;
}
