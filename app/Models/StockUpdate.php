<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        "medicine_id",
        "updated_quantity",
        "update_date",
        "update_type",
        "user_id",
    ];

    protected function casts(): array
    {
        return [
            "update_date" => "datetime",
        ];
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
