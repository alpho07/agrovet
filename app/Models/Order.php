<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'agrovet_id',
        'user_id',
        'total_amount',
        'payment_status',
        'delivery_status',
        'notes',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function agrovet()
    {
        return $this->belongsTo(Agrovet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getItemsTotalAttribute()
    {
        return $this->items->sum(fn($i) => $i->quantity * $i->unit_price);
    }
}
