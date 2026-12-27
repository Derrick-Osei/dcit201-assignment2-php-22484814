<?php
// Name: Osei Derrick Mensah | Student ID: 22484814 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

function result(bool $added): string
{
    return $added ? "added" : "rejected";
}

$record = new StudentRecord("22484814", "  Osei Derrick Mensah  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";
echo "Average with no scores: " . $record->getAverage() . "\n";

echo "\n-- Valid scores --\n";
echo "DCIT 201: " . result($record->addScore("DCIT 201", 85)) . "\n";
echo "MATH 223: " . result($record->addScore("MATH 223", 72.5)) . "\n";
echo "STAT 111: " . result($record->addScore("STAT 111", 64)) . "\n";

echo "\n-- Invalid scores --\n";
echo "Above 100: " . result($record->addScore("UGRC 210", 105)) . "\n";
echo "Below 0: " . result($record->addScore("UGRC 210", -5)) . "\n";
echo "Duplicate course: " . result($record->addScore("DCIT 201", 90)) . "\n";
echo "Bad course code: " . result($record->addScore("dcit201", 70)) . "\n";

echo "\n-- Results --\n";
echo "Score for DCIT 201: " . $record->getScore("DCIT 201") . "\n";
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
foreach (["DCIT 201", "MATH 223", "STAT 111", "UGRC 210"] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . "\n";
}

echo "\n-- Errors --\n";
try {
    new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}