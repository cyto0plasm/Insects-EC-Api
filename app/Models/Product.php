<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
      use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount',
        'weight_volume',
        'active_ingredient',
        'usage_method',
        'effectiveness_duration',
        'origin_country',
        'is_available',
        'is_featured',
        'avg_rating',
        'total_sold',
    ];

    protected $hidden = ['deleted_at'];

    protected $casts = [
    'price'        => 'float',
    'discount'     => 'float',
    'avg_rating'   => 'float',
    'is_available' => 'boolean',
    'is_featured'  => 'boolean',
];

    /**
     * Product belongs to a category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product has many images
     */
    public function images()
{
    return $this->hasMany(ProductImage::class)->orderBy('sort_order');
}

    /**
     * Get the primary image
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }
    /**
     * access inventory
     */
        public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }
    /**
     * access inventoryLogs
     */
    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class);
    }
}
