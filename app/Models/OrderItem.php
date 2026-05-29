<?php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class OrderItem extends Model
    {
        protected $guarded = [];

        // Relasi: OrderItem ini merujuk ke Menu apa?
        public function menu()
        {
            return $this->belongsTo(Menu::class, 'menu_id');
        }

        // Relasi: OrderItem ini milik Order yang mana?
        public function order()
        {
            return $this->belongsTo(Order::class, 'order_id');
        }
    }