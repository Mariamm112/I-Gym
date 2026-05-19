<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'image_url',
        'stock_quantity',
        'status',
        'reorder_level',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isSoldOut()
    {
        return $this->stock_quantity <= 0;
    }

    public function isLowStock()
    {
        return $this->stock_quantity <= $this->reorder_level;
    }

    public function getStockStatus()
    {
        if ($this->isSoldOut()) {
            return 'rupture_de_stock';
        } elseif ($this->isLowStock()) {
            return 'bientot_epuise';
        }
        return 'disponible';
    }
}
