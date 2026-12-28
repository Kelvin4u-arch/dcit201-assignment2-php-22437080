<?php
// Name: Agyapong Kelvin Agyei | Student ID: 22437080 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
