<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'pickup_date',
        'ordered_at',
        'pickup_at',
        'notes',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'ordered_at' => 'datetime',
        'pickup_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalItems()
    {
        return $this->items()->sum('quantity');
    }

    public static function generateOrderNumber()
    {
        return 'ORD-' . now()->format('Ymd') . '-' . rand(10000, 99999);
    }
}
