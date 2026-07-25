<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        "sale_date",
        "total_amount",
        "user_id",
        "customer_name",
    ];

    protected function casts(): array
    {
        return [
            "sale_date" => "datetime",
            "total_amount" => "decimal:2",
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
