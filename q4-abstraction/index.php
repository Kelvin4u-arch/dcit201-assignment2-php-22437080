<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

chdir(__DIR__); // so that output/ is always created inside this folder

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 88],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 74],
    ['Student ID' => '10000003', 'Name' => 'Esi Owusu', 'Score' => 91],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-27'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

echo '-- Case that should fail --' . PHP_EOL;
try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
