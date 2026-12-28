<?php
// Name: Obeng George Junior
// Student ID: 22464245
// Question: 1 - Encapsulation
// AI Assistance: ChatGPT was used to explain concepts and assist with debugging.
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must be exactly 8 digits."
            );
        }
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Name cannot be empty."
            );
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        return round(
            array_sum($this->scores) / count($this->scores),
            2
        );
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        return match (true) {
            $this->scores[$courseCode] >= 80 => "A",
            $this->scores[$courseCode] >= 75 => "B+",
            $this->scores[$courseCode] >= 70 => "B",
            $this->scores[$courseCode] >= 65 => "C+",
            $this->scores[$courseCode] >= 60 => "C",
            $this->scores[$courseCode] >= 55 => "D+",
            $this->scores[$courseCode] >= 50 => "D",
            $this->scores[$courseCode] >= 45 => "E",
            default => "F"
        };
    }
}
