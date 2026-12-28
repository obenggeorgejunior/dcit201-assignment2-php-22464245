<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 4

declare(strict_types=1);

// Load the interface, trait and exporter classes.
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

// Saves a report in the output folder and returns its path.
function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    // Create the output folder if it does not exist.
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Build the filename using the exporter's file extension.
    $path = $folder . '/' . $basename . '.'
        . $exporter->getFileExtension();

    // Generate and save the report.
    file_put_contents($path, $exporter->export($rows));

    return $path;
}

// Sample student records for the reports.
$rows = [
    [
        'Name' => 'Ama',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Name' => 'Kofi',
        'Course' => 'DCIT 203',
        'Score' => 78
    ],
    [
        'Name' => 'Yaw',
        'Course' => 'MATH 121',
        'Score' => 67
    ]
];

$date = '2026-12-28';

// Create the two report exporters.
$csvExporter = new CsvExporter('Student Results Report', $date);
$markdownExporter = new MarkdownExporter('Student Results Report', $date);

echo "QUESTION 4: ABSTRACTION, INTERFACES AND TRAITS" . PHP_EOL;
echo "==============================================" . PHP_EOL;

// Generate and display the CSV report.
echo PHP_EOL . "CSV REPORT" . PHP_EOL;
echo "----------" . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL;

// Save the CSV report.
$csvPath = saveReport($csvExporter, $rows, 'student_results');
echo PHP_EOL . "CSV saved to: " . $csvPath . PHP_EOL;

// Generate and display the Markdown report.
echo PHP_EOL . "MARKDOWN REPORT" . PHP_EOL;
echo "---------------" . PHP_EOL;
echo $markdownExporter->export($rows) . PHP_EOL;

// Save the Markdown report.
$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    'student_results'
);

echo PHP_EOL . "Markdown saved to: " . $markdownPath . PHP_EOL;

// Demonstrate that an abstract class cannot be instantiated.
echo PHP_EOL . "TESTING ABSTRACT CLASS" . PHP_EOL;

try {
    $report = new ReportExporter('Test Report', $date);
} catch (Error $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}