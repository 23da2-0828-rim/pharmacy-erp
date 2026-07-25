<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get("/", fn () => redirect()->route("dashboard"));

// Guest (auth) routes
Route::middleware("guest")->group(function () {
    Route::get("/login", [AuthController::class, "showLogin"])->name("login");
    Route::post("/login", [AuthController::class, "login"]);
    Route::get("/register", [AuthController::class, "showRegister"])->name("register");
    Route::post("/register", [AuthController::class, "register"]);
});

Route::post("/logout", [AuthController::class, "logout"])->middleware("auth")->name("logout");

// Authenticated routes
Route::middleware("auth")->group(function () {
    Route::get("/dashboard", [DashboardController::class, "index"])->name("dashboard");

    // Medicines: admin, manager, storekeeper can manage; cashier can only view (used for sales)
    Route::middleware("role:admin,manager,storekeeper")->group(function () {
        Route::resource("medicines", MedicineController::class)->except(["show"]);
        Route::resource("suppliers", SupplierController::class)->except(["show"]);
    });

    // Sales: admin, manager, cashier can create/view sales
    Route::middleware("role:admin,manager,cashier")->group(function () {
        Route::get("/sales", [SaleController::class, "index"])->name("sales.index");
        Route::get("/sales/create", [SaleController::class, "create"])->name("sales.create");
        Route::post("/sales", [SaleController::class, "store"])->name("sales.store");
        Route::get("/sales/{sale}", [SaleController::class, "show"])->name("sales.show");
    });

    // User management: admin only
    Route::middleware("role:admin")->group(function () {
        Route::resource("users", UserController::class)->except(["show"]);
    });

    // Reports: admin, manager
    Route::middleware("role:admin,manager")->prefix("reports")->name("reports.")->group(function () {
        Route::get("/", [ReportController::class, "index"])->name("index");
        Route::get("/sales/daily", [ReportController::class, "dailySales"])->name("sales.daily");
        Route::get("/sales/monthly", [ReportController::class, "monthlySales"])->name("sales.monthly");
        Route::get("/stock", [ReportController::class, "stock"])->name("stock");
        Route::get("/low-stock", [ReportController::class, "lowStock"])->name("low_stock");
        Route::get("/expired", [ReportController::class, "expired"])->name("expired");
        Route::get("/suppliers", [ReportController::class, "suppliers"])->name("suppliers");
        Route::get("/user-activity", [ReportController::class, "userActivity"])->name("user_activity");
    });
});
