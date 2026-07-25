<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\StockUpdate;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::with("supplier");

        if ($search = $request->get("search")) {
            $query->where(function ($q) use ($search) {
                $q->where("medicine_name", "like", "%{$search}%")
                  ->orWhere("category", "like", "%{$search}%");
            });
        }

        if ($request->get("filter") === "low_stock") {
            $query->lowStock();
        } elseif ($request->get("filter") === "expired") {
            $query->expired();
        }

        $medicines = $query->orderBy("medicine_name")->paginate(10)->withQueryString();

        return view("medicines.index", compact("medicines"));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy("supplier_name")->get();

        return view("medicines.create", compact("suppliers"));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMedicine($request);

        $medicine = Medicine::create($validated);

        StockUpdate::create([
            "medicine_id" => $medicine->id,
            "updated_quantity" => $medicine->quantity,
            "update_date" => now(),
            "update_type" => "restock",
            "user_id" => $request->user()->id,
        ]);

        return redirect()->route("medicines.index")->with("success", "Medicine added successfully.");
    }

    public function edit(Medicine $medicine)
    {
        $suppliers = Supplier::orderBy("supplier_name")->get();

        return view("medicines.edit", compact("medicine", "suppliers"));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $this->validateMedicine($request, $medicine->id);

        $originalQuantity = $medicine->quantity;

        $medicine->update($validated);

        if ($validated["quantity"] != $originalQuantity) {
            StockUpdate::create([
                "medicine_id" => $medicine->id,
                "updated_quantity" => $validated["quantity"],
                "update_date" => now(),
                "update_type" => "adjustment",
                "user_id" => $request->user()->id,
            ]);
        }

        return redirect()->route("medicines.index")->with("success", "Medicine updated successfully.");
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route("medicines.index")->with("success", "Medicine removed successfully.");
    }

    private function validateMedicine(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            "medicine_name" => ["required", "string", "max:255"],
            "category" => ["nullable", "string", "max:255"],
            "price" => ["required", "numeric", "min:0"],
            "quantity" => ["required", "integer", "min:0"],
            "reorder_level" => ["required", "integer", "min:0"],
            "expiry_date" => ["nullable", "date"],
            "supplier_id" => ["nullable", "exists:suppliers,id"],
        ]);
    }
}
