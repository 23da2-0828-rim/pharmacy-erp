<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            "full_name" => "System Administrator",
            "username" => "admin",
            "email" => "admin@pharmacy-erp.test",
            "password" => Hash::make("admin@1234"),
            "role" => "admin",
            "contact_number" => "076-1234567",
        ]);

        User::create([
            "full_name" => "Store Manager",
            "username" => "manager",
            "email" => "manager@pharmacy-erp.test",
            "password" => Hash::make("manager@1234"),
            "role" => "manager",
            "contact_number" => "076-9876543",
        ]);

        User::create([
            "full_name" => "Front Cashier",
            "username" => "cashier",
            "email" => "cashier@pharmacy-erp.test",
            "password" => Hash::make("cashier@1234"),
            "role" => "cashier",
            "contact_number" => "076-5555555",
        ]);

        User::create([
            "full_name" => "Store Keeper",
            "username" => "storekeeper",
            "email" => "storekeeper@pharmacy-erp.test",
            "password" => Hash::make("storekeeper@1234"),
            "role" => "storekeeper",
            "contact_number" => "076-1111111",
        ]);

        $supplierA = Supplier::create([
            "supplier_name" => "MedSource Distributors",
            "contact_number" => "011-2233445",
            "email" => "contact@medsource.test",
            "address" => "123 Galle Road, Colombo",
        ]);

        $supplierB = Supplier::create([
            "supplier_name" => "HealthPlus Pharma Supplies",
            "contact_number" => "011-9988776",
            "email" => "sales@healthplus.test",
            "address" => "45 Kandy Road, Kadawatha",
        ]);

        Medicine::create([
            "medicine_name" => "Paracetamol 500mg",
            "category" => "Pain Relief",
            "price" => 15.00,
            "quantity" => 200,
            "reorder_level" => 30,
            "expiry_date" => now()->addYear(),
            "supplier_id" => $supplierA->id,
        ]);

        Medicine::create([
            "medicine_name" => "Amoxicillin 250mg",
            "category" => "Antibiotic",
            "price" => 45.00,
            "quantity" => 8,
            "reorder_level" => 20,
            "expiry_date" => now()->addMonths(6),
            "supplier_id" => $supplierB->id,
        ]);

        Medicine::create([
            "medicine_name" => "Cough Syrup 100ml",
            "category" => "Cold & Flu",
            "price" => 250.00,
            "quantity" => 15,
            "reorder_level" => 10,
            "expiry_date" => now()->subDays(10),
            "supplier_id" => $supplierA->id,
        ]);
    }
}
