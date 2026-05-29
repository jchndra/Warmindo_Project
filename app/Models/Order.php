<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = []; // Mengizinkan semua kolom diisi massal

    // Relasi: Satu Order memiliki BANYAK OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}