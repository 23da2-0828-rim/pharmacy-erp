<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount("medicines");

        if ($search = $request->get("search")) {
            $query->where("supplier_name", "like", "%{$search}%");
        }

        $suppliers = $query->orderBy("supplier_name")->paginate(10)->withQueryString();

        return view("suppliers.index", compact("suppliers"));
    }

    public function create()
    {
        return view("suppliers.create");
    }

    public function store(Request $request)
    {
        $validated = $this->validateSupplier($request);

        Supplier::create($validated);

        return redirect()->route("suppliers.index")->with("success", "Supplier added successfully.");
    }

    public function edit(Supplier $supplier)
    {
        return view("suppliers.edit", compact("supplier"));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $this->validateSupplier($request);

        $supplier->update($validated);

        return redirect()->route("suppliers.index")->with("success", "Supplier updated successfully.");
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route("suppliers.index")->with("success", "Supplier removed successfully.");
    }

    private function validateSupplier(Request $request): array
    {
        return $request->validate([
            "supplier_name" => ["required", "string", "max:255"],
            "contact_number" => ["nullable", "string", "max:20"],
            "email" => ["nullable", "email", "max:255"],
            "address" => ["nullable", "string"],
        ]);
    }
}
