<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
