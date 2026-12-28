<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 4

declare(strict_types=1);

// Provides the common structure for all report exporters.
abstract class ReportExporter implements Exportable
{
    // Allows this class to reuse the timestamp method.
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each child class must define how the report header is formatted.
    abstract protected function formatHeader(array $columns): string;

    // Each child class must define how an individual row is formatted.
    abstract protected function formatRow(array $row): string;

    // Each child class must define how the report footer is formatted.
    abstract protected function formatFooter(int $count): string;

    // Provides the common export process for all child classes.
    final public function export(array $rows): string
    {
        // Get the column names from the first record.
        $columns = isset($rows[0]) ? array_keys($rows[0]) : [];

        // Start the report with its formatted header.
        $output = $this->formatHeader($columns);

        // Format and add each record to the report.
        foreach ($rows as $row) {
            $output .= PHP_EOL . $this->formatRow($row);
        }

        // Add the record count and generation date.
        $output .= PHP_EOL . $this->formatFooter(count($rows));

        return $output;
    }
}
