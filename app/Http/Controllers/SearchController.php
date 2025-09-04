<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        if ($q === '') {
            // ممكن ترجّعه للصفحة السابقة لو الحقل فاضي
            return redirect()->back();
        }

        $products = Product::query()
            ->with('brand:id,name')
            ->where('status', 'active')
            ->where(function ($qq) use ($q) {
                $qq->where('name', 'like', "%{$q}%")
                   ->orWhere('slug', 'like', "%{$q}%");
            })
            ->orderByDesc('created_at')
            ->paginate(24)
            ->withQueryString();

        return view('search.results', compact('products', 'q'));
    }
}
