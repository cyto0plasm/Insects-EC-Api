<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
     protected $fillable = [
        'product_id',
        'quantity',
        'reserved_quantity',
        'low_stock_threshold',
    ];

    /**
     * Inventory belongs to a product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Inventory has many logs
     */
    public function logs()
    {
        return $this->hasMany(InventoryLog::class);
    }
}
