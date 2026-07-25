<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            "totalMedicines" => Medicine::count(),
            "lowStockCount" => Medicine::lowStock()->count(),
            "expiredCount" => Medicine::expired()->count(),
            "totalSuppliers" => Supplier::count(),
            "todaySalesTotal" => Sale::whereDate("sale_date", now()->toDateString())->sum("total_amount"),
            "todaySalesCount" => Sale::whereDate("sale_date", now()->toDateString())->count(),
            "monthSalesTotal" => Sale::whereMonth("sale_date", now()->month)->whereYear("sale_date", now()->year)->sum("total_amount"),
        ];

        $lowStockMedicines = Medicine::lowStock()->orderBy("quantity")->take(5)->get();
        $expiringSoon = Medicine::expiringSoon(30)->orderBy("expiry_date")->take(5)->get();
        $recentSales = Sale::with("user")->latest("sale_date")->take(5)->get();

        return view("dashboard", compact("stats", "lowStockMedicines", "expiringSoon", "recentSales"));
    }
}
