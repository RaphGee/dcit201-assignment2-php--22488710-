<?php
declare(strict_types=1);

require_once 'StudentRecord.php';

header('Content-Type: text/plain');

function show(string $label, bool $result): void
{
    echo $label . ": " . ($result ? "added" : "rejected") . PHP_EOL;
}

$student = new StudentRecord("11012345", "  Ama Mensah  ");
echo "Student: {$student->getName()} ({$student->studentId})" . PHP_EOL;

show("DCIT 201, 85", $student->addScore("DCIT 201", 85));
show("DCIT 203, 77", $student->addScore("DCIT 203", 77));
show("MATH 223, 62", $student->addScore("MATH 223", 62));
show("DCIT 205, 120 (above 100)", $student->addScore("DCIT 205", 120));
show("DCIT 201, 90 (duplicate)", $student->addScore("DCIT 201", 90));
show("dcit201, 70 (bad code)", $student->addScore("dcit201", 70));

echo "Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

foreach (["DCIT 201", "DCIT 203", "MATH 223", "STAT 111"] as $code) {
    echo "Grade for $code: " . $student->getGrade($code) . PHP_EOL;
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: " . $e->getMessage() . PHP_EOL;
}

try {
    print_r($student->$scores);
} catch (Error $e) {
    echo "Reading scores: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->$studentId = "99999999";
} catch (Error $e) {
    echo "Changing ID: " . $e->getMessage() . PHP_EOL;
}
