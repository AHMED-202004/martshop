<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        // المنتج + البراند + المتغيّرات (مقاسات/ألوان)
        $product = Product::with(['brand', 'variants'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $hasSale   = $product->sale_price && $product->sale_price < $product->price;
        $priceNow  = $hasSale ? (float) $product->sale_price : (float) $product->price;
        $imageUrl  = $product->image ? asset($product->image) : asset('assets/img/placeholder.png');

        // المقاسات (حروف/أرقام) + الألوان
        $alphaSizes = $product->variants
            ->where('size_type', 'alpha')
            ->pluck('size_value')->filter()->unique()->values();

        $numSizes = $product->variants
            ->where('size_type', 'num')
            ->pluck('size_value')->filter()->unique()->values();

        $colors = $product->variants
            ->pluck('color')->filter()->unique()->values();

        return view('product.show', compact(
            'product', 'hasSale', 'priceNow', 'imageUrl',
            'alphaSizes', 'numSizes', 'colors'
        ));
    }
}
