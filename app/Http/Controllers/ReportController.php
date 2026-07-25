<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view("reports.index");
    }

    public function dailySales(Request $request)
    {
        $date = $request->get("date", now()->toDateString());

        $sales = Sale::with("items.medicine", "user")
            ->whereDate("sale_date", $date)
            ->orderBy("sale_date")
            ->get();

        $total = $sales->sum("total_amount");

        return view("reports.sales", [
            "sales" => $sales,
            "total" => $total,
            "date" => $date,
            "mode" => "daily",
        ]);
    }

    public function monthlySales(Request $request)
    {
        $month = $request->get("month", now()->format("Y-m"));
        [$year, $monthNum] = explode("-", $month);

        $sales = Sale::with("items.medicine", "user")
            ->whereYear("sale_date", $year)
            ->whereMonth("sale_date", $monthNum)
            ->orderBy("sale_date")
            ->get();

        $total = $sales->sum("total_amount");

        return view("reports.sales", [
            "sales" => $sales,
            "total" => $total,
            "date" => $month,
            "mode" => "monthly",
        ]);
    }

    public function stock()
    {
        $medicines = Medicine::with("supplier")->orderBy("medicine_name")->get();

        return view("reports.stock", compact("medicines"));
    }

    public function lowStock()
    {
        $medicines = Medicine::with("supplier")->lowStock()->orderBy("quantity")->get();

        return view("reports.low_stock", compact("medicines"));
    }

    public function expired()
    {
        $medicines = Medicine::with("supplier")->expired()->orderBy("expiry_date")->get();

        return view("reports.expired", compact("medicines"));
    }

    public function suppliers()
    {
        $suppliers = Supplier::withCount("medicines")->orderBy("supplier_name")->get();

        return view("reports.suppliers", compact("suppliers"));
    }

    public function userActivity()
    {
        $users = User::withCount("sales")
            ->with(["sales" => function ($q) {
                $q->select("user_id")->selectRaw("SUM(total_amount) as total")->groupBy("user_id");
            }])
            ->orderBy("full_name")
            ->get();

        return view("reports.user_activity", compact("users"));
    }
}
