<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 85, 'MATH 121' => 78],
    ['Student' => 'Kojo Asare', 'DCIT 201' => 72, 'MATH 121' => 81],
    ['Student' => 'Esi Owusu', 'DCIT 201' => 90, 'MATH 121' => 88],
];

$csvExporter = new CsvExporter('Student Lab Scores', '2026-12-28');
$markdownExporter = new MarkdownExporter('Student Lab Scores', '2026-12-28');

echo "CSV REPORT" . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL . PHP_EOL;

echo "MARKDOWN REPORT" . PHP_EOL;
echo $markdownExporter->export($rows) . PHP_EOL . PHP_EOL;

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $safeBasename = basename($basename);
    $filePath = $outputDirectory . '/' . $safeBasename . '.' . $e->getFileExtension();

    if (file_put_contents($filePath, $e->export($rows)) === false) {
        throw new RuntimeException("Unable to save report: " . $filePath);
    }

    return $filePath;
}

echo "Saved CSV: " . saveReport($csvExporter, $rows, 'student_scores') . PHP_EOL;
echo "Saved Markdown: " . saveReport($markdownExporter, $rows, 'student_scores') . PHP_EOL;

echo PHP_EOL . "Testing abstract class:" . PHP_EOL;
try {
    // PHP does not allow an abstract class to be instantiated.
    $report = new ReportExporter('Test', '2026-12-28');
} catch (Error $error) {
    echo "Caught: " . $error->getMessage() . PHP_EOL;
}
