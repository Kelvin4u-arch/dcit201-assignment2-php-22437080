<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
