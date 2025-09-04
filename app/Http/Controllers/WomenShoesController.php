<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class WomenShoesController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('department', 'shoes')   // نفس الرجالي
            ->where('gender', 'women')       // بس غيّرنا لـ women
            ->when(
                Schema::hasColumn('products', 'is_active'),
                fn (Builder $q) => $q->where('is_active', 1)
            )
            ->latest('id')
            ->paginate(24);

        return view('shoes.women', compact('products'));
    }
}
