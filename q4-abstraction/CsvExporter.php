<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function csvLine(array $values): string
    {
        $escaped = array_map(
            fn($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        );

        return implode(',', $escaped);
    }

    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
