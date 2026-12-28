<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 4

declare(strict_types=1);

// Provides a reusable method for adding a generation date.
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}