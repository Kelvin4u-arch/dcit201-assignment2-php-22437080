<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $value = (string) $value;
            // A value containing a comma or quote must be wrapped in quotes
            if (str_contains($value, ',') || str_contains($value, '"')) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }
            $values[] = $value;
        }
        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
