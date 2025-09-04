<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;

class DealsController extends Controller
{
    public function index(Request $r)
    {
        // مدخلات الفلاتر
        $brandIds   = (array) $r->input('brand', []);
        $colors     = (array) $r->input('color', []);
        $alphaSizes = (array) $r->input('alpha', []);   // S, M, L ...
        $numSizes   = (array) $r->input('num', []);     // 28, 29, ...
        $qText      = trim((string) $r->input('q', '')); // نص البحث (اختياري)

        // مصادر القوائم الجانبية
        $brands = Brand::select('id','name')->orderBy('name')->get();

        // لوائح العرض (عدّلها كما يلزمك)
        $availableColors = ['أحمر','أزرق','أسود','أبيض','بني','كحلي','عسلي','offwhite','Grey'];
        $alphaList       = ['2XS','XS','S','M','L','XL','One Size','11-12 سنوات'];
        $numList         = [28,29,30,31,32,33,34,35,37.5,38.5,39,40,41,42,43,44,45,46];

        // الاستعلام الأساسي
        $q = Product::query()
            ->with([
                'brand:id,name',
                'variants:id,product_id,stock,color,size_type,size_value'
            ])
            ->where('status', 'active')
            ->where('is_super_deal', true)

            // بحث نصي اختياري
            ->when($qText !== '', function ($qq) use ($qText) {
                $qq->where(function ($w) use ($qText) {
                    $w->where('name', 'like', "%{$qText}%")
                      ->orWhere('slug', 'like', "%{$qText}%");
                });
            })

            // فلاتر حسب الاختيار
            ->when(!empty($brandIds), function ($qq) use ($brandIds) {
                $qq->whereIn('brand_id', $brandIds);
            })
            ->when(!empty($colors), function ($qq) use ($colors) {
                $qq->whereHas('variants', fn($v) => $v->whereIn('color', $colors));
            })
            ->when(!empty($alphaSizes), function ($qq) use ($alphaSizes) {
                $qq->whereHas('variants', fn($v) => $v->where('size_type','alpha')
                                                     ->whereIn('size_value', $alphaSizes));
            })
            ->when(!empty($numSizes), function ($qq) use ($numSizes) {
                $qq->whereHas('variants', fn($v) => $v->where('size_type','num')
                                                     ->whereIn('size_value', $numSizes));
            });

        // بدون فلاتر -> يعرض الكل
        $products = $q->orderByDesc('id')
                      ->paginate(24)
                      ->withQueryString(); // يحافظ على معاملات الرابط

        return view('deals.index', [
            'products'        => $products,
            'brands'          => $brands,
            'availableColors' => $availableColors,
            'alphaList'       => $alphaList,
            'numList'         => $numList,

            'brandIds'        => $brandIds,
            'colors'          => $colors,
            'alphaSizes'      => $alphaSizes,
            'numSizes'        => $numSizes,
            'qText'           => $qText,
        ]);
    }
}
