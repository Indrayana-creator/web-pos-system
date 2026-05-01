<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Menggunakan Model DWH
use App\Models\Dwh\FactSales;
use App\Models\Dwh\FactInventory;
use App\Models\Dwh\FactProductPerformance;
use App\Models\Dwh\DimTime;
use App\Models\Dwh\DimProduct;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- 1. FILTER PERIODE (Tetap Dipertahankan) ---
        $period = $request->get('period', 'today');
        $startDate = Carbon::today();
        $endDate = Carbon::today()->endOfDay();

        switch ($period) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'this_week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'this_year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            case 'custom':
                if ($request->start_date && $request->end_date) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                }
                break;
        }

        // Format tanggal untuk query ke DimTime (Asumsi kolom full_date format Y-m-d)
        $startStr = $startDate->format('Y-m-d');
        $endStr = $endDate->format('Y-m-d');

        // --- 2. MENGAMBIL DATA DARI DWH ---

        // A. FACT SALES (Penjualan & Transaksi)
        // Join ke DimTime untuk filter berdasarkan tanggal
        $salesQuery = FactSales::join('dim_time', 'fact_sales.sk_time', '=', 'dim_time.sk_time')
            ->whereBetween('dim_time.full_date', [$startStr, $endStr]);

        $salesToday = $salesQuery->sum('fact_sales.total_amount');
        $transactionsTodayCount = $salesQuery->count();

        // B. FACT PRODUCT PERFORMANCE (Keuntungan & Produk Terlaris)
        // Join ke DimTime juga
        $perfQuery = FactProductPerformance::join('dim_time', 'fact_product_performance.sk_time', '=', 'dim_time.sk_time')
            ->whereBetween('dim_time.full_date', [$startStr, $endStr]);

        // Asumsi kolom 'total_profit' ada. Jika tidak, ganti dengan (total_sales - total_cost)
        $profitToday = $perfQuery->sum('fact_product_performance.total_profit');

        // Top 5 Produk
        $topSellingProducts = FactProductPerformance::join('dim_time', 'fact_product_performance.sk_time', '=', 'dim_time.sk_time')
            ->join('dim_product', 'fact_product_performance.sk_product', '=', 'dim_product.sk_product')
            ->whereBetween('dim_time.full_date', [$startStr, $endStr])
            ->select(
                'dim_product.product_name',
                DB::raw('SUM(fact_product_performance.total_sold) as total_quantity'),
                DB::raw('SUM(fact_product_performance.total_revenue) as total_sales')
            )
            ->groupBy('dim_product.product_name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get()
            ->map(function($item) {
                // Mapping agar sesuai dengan struktur view yang lama (product->name)
                $item->product = (object) ['name' => $item->product_name];
                return $item;
            });

        // C. FACT INVENTORY (Stok Menipis & Nilai Aset)
        // Inventory adalah Snapshot. Kita ambil data TERBARU (Hari ini/Terakhir ETL jalan), 
        // BUKAN dijumlahkan selama periode filter.
        
        // Cari tanggal terakhir data inventory masuk (berdasarkan full_date di DimTime)
        $latestDate = FactInventory::join('dim_time', 'fact_inventory.sk_time', '=', 'dim_time.sk_time')
            ->max('dim_time.full_date');
        
        $inventoryQuery = FactInventory::join('dim_time', 'fact_inventory.sk_time', '=', 'dim_time.sk_time')
            ->where('dim_time.full_date', $latestDate);
        
        // Stok Menipis (Misal di bawah 10)
        $lowStockProductsCount = $inventoryQuery->where('fact_inventory.quantity_on_hand', '<=', 10)->count();
        
        // List Stok Menipis (untuk view)
        $lowStockProductsList = FactInventory::join('dim_product', 'fact_inventory.sk_product', '=', 'dim_product.sk_product')
            ->join('dim_time', 'fact_inventory.sk_time', '=', 'dim_time.sk_time')
            ->where('dim_time.full_date', $latestDate)
            ->where('fact_inventory.quantity_on_hand', '<=', 10)
            ->select('dim_product.product_name as name', 'fact_inventory.quantity_on_hand as stock', 'dim_product.source_product_id as id')
            ->limit(5)
            ->get();

        // Total Produk & Supplier (Ambil dari Dimensi)
        $totalProducts = DimProduct::count();
        // $totalSuppliers = DimSupplier::count(); // Jika ada DimSupplier
        $totalSuppliers = 0; // Placeholder jika belum ada

        // D. GRAFIK PENJUALAN
        // Grafik harian untuk periode
        $salesDataChart = FactSales::join('dim_time', 'fact_sales.sk_time', '=', 'dim_time.sk_time')
            ->whereBetween('dim_time.full_date', [$startStr, $endStr])
            ->select('dim_time.full_date', DB::raw('SUM(fact_sales.total_amount) as total'))
            ->groupBy('dim_time.full_date')
            ->orderBy('dim_time.full_date')
            ->get();

        $chartLabels = [];
        $chartValues = [];
        
        // Generate semua tanggal dalam rentang (agar grafik tidak bolong)
        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            $labelStr = $currentDate->format('d M');
            $chartLabels[] = $labelStr;
            $chartValues[$dateStr] = 0;
            $currentDate->addDay();
        }
        
        foreach ($salesDataChart as $data) {
            // Pastikan format tanggal cocok
            $dateKey = Carbon::parse($data->full_date)->format('Y-m-d');
            if (isset($chartValues[$dateKey])) {
                $chartValues[$dateKey] = $data->total;
            }
        }

        // Kirim semua data ke view dengan struktur variabel $stats yang SAMA
        $stats = [
            'salesToday' => $salesToday,
            'profitToday' => $profitToday,
            'transactionsTodayCount' => $transactionsTodayCount,
            'totalProducts' => $totalProducts,
            'lowStockProductsCount' => $lowStockProductsCount,
            'lowStockProductsList' => $lowStockProductsList,
            'totalSuppliers' => $totalSuppliers,
            'topSellingProducts' => $topSellingProducts,
            'salesChartData' => json_encode(['labels' => $chartLabels, 'values' => array_values($chartValues)]),
        ];

        return view('dashboard', compact('stats'));
    }
}
