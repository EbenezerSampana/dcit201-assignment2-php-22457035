<?php
declare(strict_types=1);

/*
 * Name: Sampana Ebenezer Kwabena
 * Student ID: 22457035
 * Question 4: Abstraction (Report Exporters)
 */
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
