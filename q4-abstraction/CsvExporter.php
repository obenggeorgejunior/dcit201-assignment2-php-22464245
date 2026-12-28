<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 4

declare(strict_types=1);

// Formats report data as CSV.
class CsvExporter extends ReportExporter
{
    // Creates the CSV column headings.
    protected function formatHeader(array $columns): string
    {
        return $this->title . PHP_EOL
            . implode(',', $columns);
    }

    // Converts one record into a comma-separated row.
    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            $row
        ));
    }

    // Adds the record count and generation date.
    protected function formatFooter(int $count): string
    {
        return "Number of records: " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    // Returns the CSV file extension.
    public function getFileExtension(): string
    {
        return "csv";
    }
}