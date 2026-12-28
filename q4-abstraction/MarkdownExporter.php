<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 4

declare(strict_types=1);

// Formats report data as a Markdown table.
class MarkdownExporter extends ReportExporter
{
    // Creates the report title and table headings.
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $header .= "| " . implode(
            " | ",
            array_fill(0, count($columns), "---")
        ) . " |";

        return $header;
    }

    // Converts one record into a Markdown table row.
    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => (string) $value,
            $row
        )) . " |";
    }

    // Adds the number of records and generation date.
    protected function formatFooter(int $count): string
    {
        return PHP_EOL . PHP_EOL
            . "**Number of records:** " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    // Returns the Markdown file extension.
    public function getFileExtension(): string
    {
        return "md";
    }
}