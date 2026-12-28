<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 4

declare(strict_types=1);

// Defines the methods every report exporter must provide.
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}