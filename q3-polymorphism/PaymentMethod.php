<?php
declare(strict_types=1);

/*
 * Name: Sampana Ebenezer Kwabena
 * Student ID: 22457035
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
