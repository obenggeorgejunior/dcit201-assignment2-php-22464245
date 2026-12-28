<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 1

declare(strict_types=1);

require_once 'StudentRecord.php';
// Create a student record
$student = new StudentRecord("22464245", "Obeng George Junior");

echo "STUDENT RECORD\n";
echo "==============\n";

// Test adding valid scores
echo "Adding DCIT 201: ";
var_export($student->addScore("DCIT 201", 85));
echo "\n";

echo "Adding DCIT 203: ";
var_export($student->addScore("DCIT 203", 78));
echo "\n";

echo "Adding MATH 121: ";
var_export($student->addScore("MATH 121", 67));
echo "\n";

// Test invalid score
echo "Adding score above 100: ";
var_export($student->addScore("DCIT 205", 105));
echo "\n";

// Test duplicate course
echo "Adding duplicate course: ";
var_export($student->addScore("DCIT 201", 90));
echo "\n";

// Test invalid course code
echo "Adding invalid course code: ";
var_export($student->addScore("dcit 205", 70));
echo "\n";

// Display student information
echo "\nName: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n";
echo "Number of courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";

// Display scores and grades
echo "\nGRADES\n";
echo "======\n";

echo "DCIT 201: " . $student->getScore("DCIT 201") . " - " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getScore("DCIT 203") . " - " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 121: " . $student->getScore("MATH 121") . " - " . $student->getGrade("MATH 121") . "\n";

echo "Missing course grade: " . $student->getGrade("DCIT 204") . "\n";

// Test empty name
echo "\nTESTING EMPTY NAME\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test private scores property
echo "\nTESTING PRIVATE PROPERTY\n";

try {
    $student->scores = [];
} catch (Error $e) {
    echo "Error: Cannot access private scores property.\n";
}

// Test readonly student ID
echo "\nTESTING READONLY PROPERTY\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}