<?php


namespace App\Http\Controllers;

use App\Models\Product;

class NewProductsController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'brand:id,name',
            'variants:id,product_id,stock,size_type,size_value'
        ])
        ->where('status', 'active')
        ->where('is_new', true)
        ->orderByDesc('created_at')
        ->paginate(24);

        return view('new-products.index', compact('products'));
    }
}

