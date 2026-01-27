<?php

namespace App\Support\DemoData;

use Illuminate\Support\Collection;

class AlertsDemo
{
    public static function alerts(): Collection
    {
        return collect([
            ['severity' => 'out', 'sku' => 'SKU-90011', 'product' => 'A4 Printer Paper (500)', 'branch_id' => 'saddar', 'branch' => 'Branch - Saddar', 'stock' => 0, 'reorder' => 15, 'updated' => 'Today'],
            ['severity' => 'low', 'sku' => 'SKU-10021', 'product' => 'USB-C Cable 1m', 'branch_id' => 'main', 'branch' => 'Main Outlet', 'stock' => 3, 'reorder' => 10, 'updated' => 'Today'],
            ['severity' => 'low', 'sku' => 'SKU-55102', 'product' => 'Thermal Paper Roll', 'branch_id' => 'gulberg', 'branch' => 'Branch - Gulberg', 'stock' => 5, 'reorder' => 20, 'updated' => 'Yesterday'],
            ['severity' => 'low', 'sku' => 'SKU-30110', 'product' => 'Wireless Mouse', 'branch_id' => 'dha', 'branch' => 'Branch - DHA', 'stock' => 2, 'reorder' => 8, 'updated' => '2 days ago'],
        ]);
    }
}
