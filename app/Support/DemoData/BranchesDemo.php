<?php

namespace App\Support\DemoData;

class BranchesDemo
{
    public static function all(): array
    {
        return [
            [
                'id' => 'main',
                'name' => 'Main Outlet',
                'city' => 'Karachi',
                'manager' => 'Ahsan Khan',
                'status' => 'Active',
                'products' => 820,
                'low_stock' => 18,
                'out_of_stock' => 4,
            ],
            [
                'id' => 'gulberg',
                'name' => 'Branch - Gulberg',
                'city' => 'Lahore',
                'manager' => 'Hira Malik',
                'status' => 'Active',
                'products' => 540,
                'low_stock' => 11,
                'out_of_stock' => 2,
            ],
            [
                'id' => 'dha',
                'name' => 'Branch - DHA',
                'city' => 'Lahore',
                'manager' => 'Saad Ali',
                'status' => 'Active',
                'products' => 460,
                'low_stock' => 7,
                'out_of_stock' => 1,
            ],
            [
                'id' => 'saddar',
                'name' => 'Branch - Saddar',
                'city' => 'Rawalpindi',
                'manager' => 'Maryam Iqbal',
                'status' => 'Active',
                'products' => 390,
                'low_stock' => 9,
                'out_of_stock' => 2,
            ],
        ];
    }

    public static function find(string $id): ?array
    {
        foreach (self::all() as $b) {
            if ($b['id'] === $id) return $b;
        }
        return null;
    }
}
