<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("stock_updates", function (Blueprint $table) {
            $table->id();
            $table->foreignId("medicine_id")->constrained("medicines")->cascadeOnDelete();
            $table->integer("updated_quantity");
            $table->dateTime("update_date");
            $table->enum("update_type", ["restock", "sale", "adjustment"])->default("adjustment");
            $table->foreignId("user_id")->nullable()->constrained("users")->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("stock_updates");
    }
};
