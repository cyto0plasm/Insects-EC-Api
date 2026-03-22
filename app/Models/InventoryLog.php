<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'product_id',
        'admin_id',
        'type',
        'quantity_change',
        'note',
    ];

    /**
     * Log belongs to a product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Log belongs to an admin
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
