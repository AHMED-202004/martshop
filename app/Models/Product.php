<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id','name','slug','price','sale_price','image','in_stock',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    // app/Models/Product.php
protected $casts = [
    'is_new' => 'boolean',
];


    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // سعر نهائي: لو في خصم يستخدمه
    public function getFinalPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }
}