<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 2
// This file is intentionally invalid. Run separately to demonstrate final-method protection.

require_once __DIR__ . '/FoodItem.php';

class TestFoodItem extends FoodItem
{
    public function getSku(): string
    {
        return 'CHANGED';
    }
}
