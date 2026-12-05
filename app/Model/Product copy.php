<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Brand;
use App\Model\Category;

class Product extends Model
{
    protected $fillable = [
        'name',
        'brand_id',
        'category_id',
        'model_id',
        'description',
        'price',
        'stock',
        'status',
        'image',
           'cost_price',
        'Sku'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function model()
    {
        return $this->belongsTo(\App\Model\Models::class, 'model_id');
    }
    public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
}