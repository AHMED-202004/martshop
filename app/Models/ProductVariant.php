<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id','size_type','size_value','color','in_stock',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}