<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "full_name",
        "username",
        "email",
        "password",
        "role",
        "contact_number",
        "is_active",
    ];

    protected $hidden = [
        "password",
        "remember_token",
    ];

    protected function casts(): array
    {
        return [
            "email_verified_at" => "datetime",
            "password" => "hashed",
            "is_active" => "boolean",
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === "admin";
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function stockUpdates()
    {
        return $this->hasMany(StockUpdate::class);
    }
}
