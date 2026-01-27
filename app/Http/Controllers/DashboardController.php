<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Dummy KPIs
        $kpis = [
            'total_products' => 1240,
            'total_stock'    => 58210,
            'low_stock'      => 37,
            'out_of_stock'   => 9,
        ];

        // Dummy chart: stock by branch
        $branchChart = [
            'labels' => ['Main Outlet', 'Branch - Gulberg', 'Branch - DHA', 'Branch - Saddar'],
            'values' => [21000, 14500, 13200, 9510],
        ];

        // Dummy low stock table
        $lowStockItems = [
            ['sku' => 'SKU-10021', 'product' => 'USB-C Cable 1m', 'branch' => 'Main Outlet', 'stock' => 3, 'reorder' => 10],
            ['sku' => 'SKU-30110', 'product' => 'Wireless Mouse',  'branch' => 'Branch - DHA', 'stock' => 2, 'reorder' => 8],
            ['sku' => 'SKU-55102', 'product' => 'Thermal Paper Roll', 'branch' => 'Branch - Gulberg', 'stock' => 5, 'reorder' => 20],
        ];

        return view('dashboard.index', compact('kpis', 'branchChart', 'lowStockItems'));
    }
}
