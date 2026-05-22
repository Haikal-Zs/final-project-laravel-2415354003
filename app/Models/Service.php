<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    // Mendaftarkan kolom mana saja yang BOLEH diisi secara massal (Mass Assignment)
    protected $fillable = ["name", "price", "description", "status"];

    // Mengubah tipe data mentah database ke tipe data PHP secara otomatis saat diakses
    protected function casts(): array
    {
        return [
            "status" => "boolean", // Di database 1/0, di PHP dibaca true/false
            "price" => "integer",  // Memastikan harga bertipe data integer
        ];
    }

    // Mendefinisikan Relasi: 1 Service dapat digunakan oleh Banyak Subscription (1 to Many)
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}