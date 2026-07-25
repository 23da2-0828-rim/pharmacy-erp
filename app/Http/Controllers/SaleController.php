<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with("user");

        if ($date = $request->get("date")) {
            $query->whereDate("sale_date", $date);
        }

        $sales = $query->latest("sale_date")->paginate(15)->withQueryString();

        return view("sales.index", compact("sales"));
    }

    public function create()
    {
        $medicines = Medicine::where("quantity", ">", 0)->orderBy("medicine_name")->get();

        return view("sales.create", compact("medicines"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "customer_name" => ["nullable", "string", "max:255"],
            "items" => ["required", "array", "min:1"],
            "items.*.medicine_id" => ["required", "exists:medicines,id"],
            "items.*.quantity" => ["required", "integer", "min:1"],
        ]);

        $sale = DB::transaction(function () use ($validated, $request) {
            $sale = Sale::create([
                "sale_date" => now(),
                "total_amount" => 0,
                "user_id" => $request->user()->id,
                "customer_name" => $validated["customer_name"] ?? null,
            ]);

            $total = 0;

            foreach ($validated["items"] as $item) {
                $medicine = Medicine::lockForUpdate()->findOrFail($item["medicine_id"]);

                if ($item["quantity"] > $medicine->quantity) {
                    throw ValidationException::withMessages([
                        "items" => "Not enough stock for {$medicine->medicine_name}. Available: {$medicine->quantity}.",
                    ]);
                }

                $subtotal = $medicine->price * $item["quantity"];
                $total += $subtotal;

                SaleItem::create([
                    "sale_id" => $sale->id,
                    "medicine_id" => $medicine->id,
                    "quantity" => $item["quantity"],
                    "unit_price" => $medicine->price,
                    "subtotal" => $subtotal,
                ]);

                $medicine->decrement("quantity", $item["quantity"]);

                StockUpdate::create([
                    "medicine_id" => $medicine->id,
                    "updated_quantity" => $medicine->quantity,
                    "update_date" => now(),
                    "update_type" => "sale",
                    "user_id" => $request->user()->id,
                ]);
            }

            $sale->update(["total_amount" => $total]);

            return $sale;
        });

        return redirect()->route("sales.show", $sale)->with("success", "Sale recorded successfully.");
    }

    public function show(Sale $sale)
    {
        $sale->load("items.medicine", "user");

        return view("sales.show", compact("sale"));
    }
}
