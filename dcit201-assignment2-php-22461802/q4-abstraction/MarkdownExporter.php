<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . PHP_EOL . PHP_EOL;
        $header .= '| ' . implode(' | ', $columns) . ' |' . PHP_EOL;
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            fn($value): string => (string) $value,
            array_values($row)
        )) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . PHP_EOL . '**Records:** ' . $count
            . '  ' . PHP_EOL . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
