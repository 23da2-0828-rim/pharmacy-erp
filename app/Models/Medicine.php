<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        "medicine_name",
        "category",
        "price",
        "quantity",
        "reorder_level",
        "expiry_date",
        "supplier_id",
    ];

    protected function casts(): array
    {
        return [
            "expiry_date" => "date",
            "price" => "decimal:2",
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockUpdates()
    {
        return $this->hasMany(StockUpdate::class);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn("quantity", "<=", "reorder_level");
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereDate("expiry_date", "<", now()->toDateString());
    }

    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        return $query->whereBetween("expiry_date", [now()->toDateString(), now()->addDays($days)->toDateString()]);
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }
}
