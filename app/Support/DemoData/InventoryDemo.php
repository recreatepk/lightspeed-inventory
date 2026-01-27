<?php

namespace App\Support\DemoData;

use Illuminate\Support\Collection;

class InventoryDemo
{
    public static function branches(): array
    {
        return [
            ['id' => 'main', 'name' => 'Main Outlet'],
            ['id' => 'gulberg', 'name' => 'Branch - Gulberg'],
            ['id' => 'dha', 'name' => 'Branch - DHA'],
            ['id' => 'saddar', 'name' => 'Branch - Saddar'],
        ];
    }

    public static function items(): Collection
    {
        return collect([
            [
                'id' => 1,
                'sku' => 'SKU-10021',
                'name' => 'USB-C Cable 1m',
                'category' => 'Accessories',
                'branch_id' => 'main',
                'branch' => 'Main Outlet',
                'stock' => 3,
                'reorder' => 10,
                'price' => 899,
            ],
            [
                'id' => 2,
                'sku' => 'SKU-30110',
                'name' => 'Wireless Mouse',
                'category' => 'Accessories',
                'branch_id' => 'dha',
                'branch' => 'Branch - DHA',
                'stock' => 2,
                'reorder' => 8,
                'price' => 2499,
            ],
            [
                'id' => 3,
                'sku' => 'SKU-55102',
                'name' => 'Thermal Paper Roll',
                'category' => 'Supplies',
                'branch_id' => 'gulberg',
                'branch' => 'Branch - Gulberg',
                'stock' => 5,
                'reorder' => 20,
                'price' => 260,
            ],
            [
                'id' => 4,
                'sku' => 'SKU-77801',
                'name' => 'Barcode Scanner',
                'category' => 'Hardware',
                'branch_id' => 'main',
                'branch' => 'Main Outlet',
                'stock' => 14,
                'reorder' => 5,
                'price' => 13500,
            ],
            [
                'id' => 5,
                'sku' => 'SKU-90011',
                'name' => 'A4 Printer Paper (500)',
                'category' => 'Supplies',
                'branch_id' => 'saddar',
                'branch' => 'Branch - Saddar',
                'stock' => 0,
                'reorder' => 15,
                'price' => 1550,
            ],
        ]);
    }
}
