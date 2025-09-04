<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    /**
     * يرجع عدد عناصر السلة بصيغة JSON ليتم قراءته من الواجهات.
     */
    public function count(Request $request): JsonResponse
    {
        $count = 0;

        // لو السلة محفوظة كمصفوفة عناصر في السيشن:
        $items = $request->session()->get('cart_items');
        if (is_array($items)) {
            $count = count($items);
        }
        // أو لو بتخزّن رقمًا جاهزًا باسم cart_count:
        elseif ($request->session()->has('cart_count')) {
            $count = (int) $request->session()->get('cart_count');
        }

        return response()->json(['count' => $count]);
    }
}
