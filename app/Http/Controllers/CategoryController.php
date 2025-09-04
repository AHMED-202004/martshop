<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * شجرة التصنيفات كاملة (عنوان + أطفال).
     */
    private array $TREE = [

        // أحذية
        'shoes' => [
            'title' => 'أحذية',
            'children' => [
                'men' => [
                    'title'    => 'أحذية رجالية',
                    'children' => [
                        'sport'    => 'رياضي',
                        'formal'   => 'رسمية وكلاسيك',
                        'boots'    => 'بسطاير/جزمة',
                        'casual'   => 'كاجوال',
                        'topsider' => 'توبي سايدر',
                        'medical'  => 'أحذية طبية',
                        'sandals'  => 'صنادل و شباشب',
                    ],
                ],
                'women' => [
                    'title'    => 'أحذية نسائية',
                    'children' => [
                        'sport'   => 'أحذية رياضية',
                        'boots'   => 'جزم وبسطاير',
                        'heels'   => 'روبي و كعب',
                        'medical' => 'أحذية طبية',
                        'bridal'  => 'بابيه و زفاف',
                        'casual'  => 'كاجوال',
                        'sandals' => 'صنادل و شباشب',
                    ],
                ],
                'kids' => [
                    'title'    => 'أحذية أطفال',
                 
                ],
            ],
        ],

        // الملابس
        'clothing' => [
            'title' => 'الملابس',
            'children' => [
                'men' => [
                    'title'    => 'ملابس رجالي',
                    'children' => [
                        'jeans'     => 'بناطيل جينز',
                        'pants'     => 'بناطيل كاجوال',
                        'sport'     => 'بناطيل رياضية',
                        'shorts'    => 'شورتات',
                        'shirts'    => 'قمصان',
                        'tshirts'   => 'تيشرتات',
                        'pajamas'   => 'بيجامات',
                        'jackets'   => 'جاكيتات ومعاطف',
                        'underwear' => 'ملابس داخلية',
                    ],
                ],
                'women' => [
                    'title'    => 'ملابس نسائي',
                    'children' => [
                        'underwear' => 'الملابس الداخلية',
                        'homewear'  => 'ملابس بيتية',
                        'pajamas'   => 'بيجامات',
                        'jackets'   => 'جاكيتات ومعاطف',
                        'tops'      => 'بلوز وقمصان',
                        'abayas'    => 'عبايات',
                        'dresses'   => 'فساتين',
                    ],
                ],
                'kids' => [
                    'title'    => 'ملابس أطفال',
                    'children' => [
                        'sets'      => 'بيجامات وأطقم',
                        'tops'      => 'بلوز وقمصان',
                        'dresses'   => 'فساتين',
                        'jackets'   => 'سترات وجاكيتات',
                        'bottoms'   => 'بناطيل و شورتات',
                        'underwear' => 'ملابس داخلية',
                        'blankets'  => 'كوفليات ومناشف',
                    ],
                ],
            ],
        ],

        // عطور
        'perfumes' => [
            'title' => 'عطور',
            'children' => [
                // يمين
                'men'     => 'عطور رجالية',
                'air'     => 'معطرات الجو والفراش',
                'bukhoor' => 'بخور',
                // يسار
                'women'   => 'عطور نسائية',
                'hair'    => 'عطور الشعر',
                'body'    => 'معطرات الجسم ومزيل العرق',
            ],
        ],

        // قسم الجمال
        'beauty' => [
            'title' => 'قسم الجمال',
            'children' => [
                'makeup' => [
                    'title' => 'الجمال',
                    'children' => [
                        'lips'  => 'مكياج الشفاه',
                        'eyes'  => 'مكياج العيون',
                        'face'  => 'مكياج الوجه',
                        'nails' => 'طلاء الأظافر',
                    ],
                ],
                'herb' => [
                    'title' => 'MART HERB',
                    'children' => [
                        'skin'     => 'العناية بالبشرة',
                        'body'     => 'العناية بالجسم',
                        'hair'     => 'العناية بالشعر',
                        'oral'     => 'العناية بالفم والأسنان',
                        'nailcare' => 'العناية بالأظافر',
                        'foot'     => 'العناية بالقدم',
                    ],
                ],
            ],
        ],

        // ساعات
        'watches' => [
            'title' => 'ساعات',
            'children' => [
                'men' => [
                    'title' => 'ساعات رجالية',
                    'children' => [
                        'leather' => 'ساعات جلدية',
                        'metal'   => 'ساعات معدنية',
                    ],
                ],
                'women' => [
                    'title' => 'ساعات نسائية',
                    'children' => [
                        'leather' => 'ساعات جلدية',
                        'metal'   => 'ساعات معدنية',
                    ],
                ],
                'smart' => 'ساعات ذكية',
            ],
        ],

        // إلكترونيات
        'electronics' => [
            'title' => 'إلكترونيات',
            'children' => [
                'phones' => [
                    'title' => 'موبايلات وأجهزة لوحية',
                    'children' => [
                        'samsung' => 'SAMSUNG',
                        'iphone'  => 'iPhone',
                        'xiaomi'  => 'Xiaomi',
                        'nokia'   => 'NOKIA',
                        'oppo'    => 'Oppo',
                        'realme'  => 'Realme',
                    ],
                ],
                'computing' => [
                    'title' => 'لابتوب وكمبيوتر',
                    'children' => [
                        'laptops'        => 'لابتوب',
                        'desktops'       => 'كمبيوتر مكتبي',
                        'pc-accessories' => 'اكسسوارات الكمبيوتر',
                    ],
                ],
                'mobile-acc' => [
                    'title' => 'سماعات و اكسسوارات الهواتف',
                    'children' => [
                        'audio'  => 'سماعات',
                        'cables' => 'شواحن وكابلات',
                        'cases'  => 'أغطية وحمايات',
                    ],
                ],
            ],
        ],

        // شنط وإكسسوارات
        'bags' => [
            'title' => 'شنط واكسسوارات',
            'children' => [
                'women' => [
                    'title' => 'شنط وإكسسوارات',
                    'children' => [
                        'shoulder'         => 'شنط كتف',
                        'laptop'           => 'شنط لابتوب',
                        'sport'            => 'شنط رياضية',
                        'wallets-women'    => 'محافظ نسائية',
                        'accessories-women'=> 'اكسسوارات للنساء',
                    ],
                ],
                'school' => [
                    'title' => 'مدرسة وقرطاسية',
                    'children' => [
                        'school'     => 'حقائب مدرسية',
                        'stationery' => 'قرطاسية',
                        'others'     => 'اكسسوارات أخرى',
                    ],
                ],
                'men' => [
                    'title' => 'اكسسوارات رجال',
                    'children' => [
                        'wallets-men' => 'محافظ رجالية',
                        'belts'       => 'أحزمة',
                        'sunglasses'  => 'نظارات شمسية',
                    ],
                ],
            ],
        ],

        // الأطفال والألعاب
        'kids' => [
            'title' => 'الأطفال والألعاب',
            'children' => [
                'games' => [
                    'title' => 'الألعاب',
                    'children' => [
                        'educational' => 'ألعاب تعليمية',
                        'blocks'      => 'ألعاب تركيب',
                        'dolls'       => 'دمى ومجسمات',
                    ],
                ],
                'baby' => [
                    'title' => 'مستلزمات الأطفال والرضّع',
                    'children' => [
                        'strollers' => 'عربات وكراسي',
                        'diapers'   => 'حفاظات ومناديل',
                        'feeding'   => 'رضّاعات ولوازم',
                    ],
                ],
            ],
        ],

        // الرياضة و الصحة
        'sporthealth' => [
            'title' => 'الرياضة و الصحة',
            'children' => [
                'sport' => [
                    'title' => 'الرياضة',
                    'children' => [
                        'shakers'     => 'شيكرات ومطارات',
                        'supplements' => 'مكملات غذائية وبروتين',
                        'home-gym'    => 'جيم في بيتك',
                        'football'    => 'منتجات كرة القدم',
                        'other'       => 'رياضات أخرى',
                    ],
                ],
                'health' => [
                    'title' => 'الصحة',
                    'children' => [
                        'braces'   => 'مشدات وأحزمة طبية',
                        'massage'  => 'أجهزة مساج وتدليك',
                        'personal' => 'العناية الشخصية',
                        'pillows'  => 'مخدات ومساند طبية',
                        'insoles'  => 'ضبانات',
                        'supplies' => 'مستلزمات طبية',
                    ],
                ],
            ],
        ],

        // المنزل والحديقة
        'home' => [
            'title' => 'المنزل والحديقة',
            'children' => [
                'accessories' => [
                    'title' => 'اكسسوارات المنزل',
                    'children' => [
                        'office'   => 'اكسسوارات مكتبية',
                        'kitchen'  => 'أدوات و مستلزمات للمطبخ',
                        'cleaning' => 'مستلزمات التنظيف',
                    ],
                ],
                'furniture' => [
                    'title' => 'مفروشات',
                    'children' => [
                        'curtains' => 'ستائر وبرداي',
                        'bath'     => 'مستلزمات واكسسوارات الحمام',
                        'towels'   => 'مناشف وبشاكير',
                        'tables'   => 'كراسي وطاولات',
                        'blankets' => 'بطانيات و أغطية',
                        'decor'    => 'رفوف و ديكورات منزلية',
                        'baskets'  => 'سلال',
                        'pillows'  => 'مخدات',
                    ],
                ],
                'garden' => [
                    'title' => 'الإضاءة والحديقة',
                    'children' => [
                        'lighting'   => 'إنارة',
                        'garden'     => 'منتجات الحديقة',
                        'pets'       => 'مستلزمات الحيوانات',
                        'appliances' => 'كهربائيات المنزل',
                    ],
                ],
            ],
        ],

        // كتب وروايات
        'books' => [
            'title' => 'كتب و روايات',
            'children' => [
                'education' => 'كتب تعليمية',
                'novels'    => 'روايات وقصص',
            ],
        ],
    ];

    /** صفحة الجذور */
    public function index()
    {
        $roots = [];
        foreach ($this->TREE as $slug => $node) {
            $roots[] = ['slug' => $slug, 'title' => $node['title'] ?? $this->pretty($slug)];
        }
        return view('category.index', compact('roots'));
    }

    /** عرض أي مستوى: /c/{path...} */
    public function show(string $path)
    {
        $path = trim($path, '/');
        $segments = array_values(array_filter(explode('/', $path)));

        if (empty($segments)) {
            return redirect()->route('categories.index');
        }

        // اختصارات beauty
        if ($segments[0] === 'beauty' && isset($segments[1])) {
            $second = $segments[1];
            $herbKeys   = ['skin','body','hair','oral','nailcare','foot'];
            $makeupKeys = ['lips','eyes','face','nails'];
            if (in_array($second, $herbKeys, true))   array_splice($segments, 1, 0, 'herb');
            elseif (in_array($second, $makeupKeys, true)) array_splice($segments, 1, 0, 'makeup');
        }

        // رابط نظامي
        $canonical = implode('/', $segments);
        if ($canonical !== $path) {
            return redirect('/c/' . $canonical, 301);
        }

        // تتبّع الشجرة + breadcrumbs
        $node = $this->TREE;
        $breadcrumbs = [
            ['title' => 'الرئيسية',   'href' => url('/')],
            ['title' => 'التصنيفات', 'href' => route('categories.index')],
        ];
        $hrefAcc = '/c';
        $currentTitle = null;

        foreach ($segments as $seg) {
            if (isset($node[$seg])) {
                $node = $node[$seg];
            } elseif (isset($node['children'][$seg])) {
                $node = $node['children'][$seg];
            } else {
                abort(404);
            }
            
            $title = is_array($node) && isset($node['title']) ? $node['title'] : $this->pretty($seg);
            $hrefAcc .= '/' . $seg;
            $breadcrumbs[] = ['title' => $title, 'href' => url($hrefAcc)];
            $currentTitle = $title;
        }

        // الأطفال
        $children = [];
        if (isset($node['children']) && is_array($node['children'])) {
            foreach ($node['children'] as $slug => $child) {
                $children[$slug] = is_array($child) ? ($child['title'] ?? $this->pretty($slug)) : $child;
            }
        }

        // منتجات + فلاتر
       // منتجات + فلاتر (عام)
$products = collect();
$filters  = [];

// صفحات تحتاج تجميع من عدّة مسارات (مثلاً أحذية رجال/نساء أو الملابس العامة)
$aggregateable = [
    'shoes/men', 'shoes/women', 'shoes',
    'clothing/men', 'clothing/women', 'clothing/kids', 'clothing',
];

if (in_array($canonical, $aggregateable, true)) {
    // نجمع من أكثر من مسار
    $products = collect($this->aggregateProducts($canonical));
} else {
    // صفحة فرعية مباشرة (مثل perfumes/men) → خذها كما هي من الديمو
    $products = collect($this->demoProducts($canonical));
}

// نُثري الداتا لتشتغل الفلاتر (ماركة/لون/مقاسات) حتى لو جاي من demoProducts
$products = $products->map(function ($p) {
    $p['brand'] = $p['brand'] ?? $this->guessBrand($p['name'] ?? '');
    $p['color'] = $p['color'] ?? $this->guessColor($p['name'] ?? '');
    $p['sizes'] = array_values(array_map(fn ($s) => (string) $s, $p['sizes'] ?? []));
    return $p;
});

$filters = $this->buildFilters($products);
// داخل CategoryController@show … قرب هذا الجزء:
if ($canonical === 'shoes/men') {
    $products = collect($this->aggregateProducts('shoes/men'));
    $filters  = $this->buildFilters($products);

// أضف هذا البلوك للنسائي:
} elseif ($canonical === 'shoes/women') {
    $products = collect($this->aggregateProducts('shoes/women'));
    $filters  = $this->buildFilters($products);
} elseif ($canonical === 'shoes') { // <— الجديد
    $products = collect($this->aggregateProducts('shoes'));
    $filters  = $this->buildFilters($products);

} else {
    $products = collect($this->demoProducts($canonical));
    $filters  = [];
}
if ($canonical === 'clothing/men') {
    $products = collect($this->aggregateProducts('clothing/men'));
    $filters  = $this->buildFilters($products);
} elseif ($canonical === 'clothing/women') {
    $products = collect($this->aggregateProducts('clothing/women'));
    $filters  = $this->buildFilters($products);
} elseif ($canonical === 'clothing/kids') {
    $products = collect($this->aggregateProducts('clothing/kids'));
    $filters  = $this->buildFilters($products);
} elseif ($canonical === 'clothing') {
    $products = collect($this->aggregateProducts('clothing'));
    $filters  = $this->buildFilters($products);
}

if ($canonical === 'perfumes') {
    $products = collect($this->aggregatePerfumes('perfumes'));
    $filters  = $this->buildFilters($products);
} elseif (str_starts_with($canonical, 'perfumes/')) {
    $products = collect($this->aggregatePerfumes($canonical));
    $filters  = $this->buildFilters($products);
}
// لاحظ: $canonical = strtolower(trim($requestedPath, '/')); // حسب طريقتك
if ($canonical === 'beauty') {
    $products = collect($this->aggregateBeauty('beauty'));
    $filters  = $this->buildFilters($products);

} elseif (str_starts_with($canonical, 'beauty/makeup')) {
    // الجمال فقط
    $products = collect($this->aggregateBeauty($canonical === 'beauty/makeup'
        ? 'beauty/makeup'
        : $canonical)); // يسمح بالفرع النهائي مثل lips/eyes...
    $filters  = $this->buildFilters($products);

} elseif (str_starts_with($canonical, 'beauty/herb')) {
    // MART HERB فقط
    $products = collect($this->aggregateBeauty($canonical === 'beauty/herb'
        ? 'beauty/herb'
        : $canonical));
    $filters  = $this->buildFilters($products);

} elseif ($canonical === 'perfumes') {
    // كما عندك
    $products = collect($this->aggregatePerfumes('perfumes'));
    $filters  = $this->buildFilters($products);

} elseif (str_starts_with($canonical, 'perfumes/')) {
    // كما عندك
    $products = collect($this->aggregatePerfumes($canonical));
    $filters  = $this->buildFilters($products);
}


        return view('category.show', [
            'path'        => $canonical,
            'title'       => $currentTitle ?? 'التصنيف',
            'breadcrumbs' => $breadcrumbs,
            'children'    => $children,
            'segments'    => $segments,
            'products'    => $products,
            'filters'     => $filters,
        ]);
    }
    /** يجمّع منتجات الجمال (Makeup) و MART HERB بنفس أسلوب العطور */
private function aggregateBeauty(string $prefix): array
{
    $all = [];

    // أقسام الجمال (Makeup)
    $makeupLips       = ['beauty/makeup/lips'];
    $makeupEyes       = ['beauty/makeup/eyes'];
    $makeupFace       = ['beauty/makeup/face'];
    $makeupNailpolish = ['beauty/makeup/nailpolish'];

    // أقسام MART HERB (العناية)
    $herbSkin        = ['beauty/herb/skin'];
    $herbBody        = ['beauty/herb/body'];
    $herbHair        = ['beauty/herb/hair'];
    $herbMouthTeeth  = ['beauty/herb/mouth_teeth'];
    $herbNailcare    = ['beauty/herb/nailcare'];
    $herbFoot        = ['beauty/herb/foot'];
    $herbOral        = ['beauty/herb/oral'];

    // مجموعات جاهزة حسب المستوى
    $makeupAll = array_merge($makeupLips, $makeupEyes, $makeupFace, $makeupNailpolish);
    $herbAll   = array_merge($herbSkin, $herbBody, $herbHair, $herbMouthTeeth, $herbNailcare, $herbFoot, $herbOral);

    // من نجمع؟
    $paths = match ($prefix) {
        // صفحات make-up الرئيسية والفرعية
        'beauty/makeup'          => $makeupAll,
        'beauty/makeup/lips'     => $makeupLips,
        'beauty/makeup/eyes'     => $makeupEyes,
        'beauty/makeup/face'     => $makeupFace,
        'beauty/makeup/nailpolish'=> $makeupNailpolish,

        // صفحات herb الرئيسية والفرعية
        'beauty/herb'            => $herbAll,
        'beauty/herb/skin'       => $herbSkin,
        'beauty/herb/body'       => $herbBody,
        'beauty/herb/hair'       => $herbHair,
        'beauty/herb/mouth_teeth'=> $herbMouthTeeth,
        'beauty/herb/nailcare'   => $herbNailcare,
        'beauty/herb/foot'       => $herbFoot,
        'beauty/herb/oral'       => $herbOral,

        // صفحة "قسم الجمال" تجمع الاثنين
        'beauty'                 => array_merge($makeupAll, $herbAll),

        default                  => [], // مسار غير معروف
    };

    foreach ($paths as $p) {
        foreach ($this->demoProducts($p) as $prod) {
            // اكتمال بيانات الفلاتر (نفس نمطك تمامًا)
            $prod['brand'] = $prod['brand'] ?? $this->guessBrand($prod['name'] ?? '');
            $prod['color'] = $prod['color'] ?? $this->guessColor($prod['name'] ?? '');
            $prod['sizes'] = array_values(array_map(fn($s)=>(string)$s, $prod['sizes'] ?? []));
            $all[] = $prod;
        }
    }

    return $all;
}

// يجمع كل منتجات قسم العطور (أو فرع معيّن منه) من الديمو
private function aggregatePerfumes(string $prefix): array
{
    $all = [];

    // مسارات العطور المتوفرة في الديمو (مطابقة لما أضفته في demoProducts)
    $menPaths     = ['perfumes/men'];
    $womenPaths   = ['perfumes/women'];
    $airPaths     = ['perfumes/air'];
    $bukhoorPaths = ['perfumes/bukhoor'];
    $hairPaths    = ['perfumes/hair'];
    $bodyPaths    = ['perfumes/body'];

    // حدّد أي مجموعة نجمع بناءً على الـ prefix المطلوب
    $paths = match ($prefix) {
        'perfumes/men'     => $menPaths,
        'perfumes/women'   => $womenPaths,
        'perfumes/air'     => $airPaths,
        'perfumes/bukhoor' => $bukhoorPaths,
        'perfumes/hair'    => $hairPaths,
        'perfumes/body'    => $bodyPaths,

        // صفحة الجذر /c/perfumes → نجمع الكل
        'perfumes'         => array_merge(
            $menPaths, $womenPaths, $airPaths, $bukhoorPaths, $hairPaths, $bodyPaths
        ),

        // أو لو مرّرت المسار كامل مثل perfumes/men أو perfumes/air… الخ
        default => (str_starts_with($prefix, 'perfumes/')) ? [$prefix] : [],
    };

    foreach ($paths as $p) {
        foreach ($this->demoProducts($p) as $prod) {
            // اكتمال بيانات الفلاتر (ماركة/لون/قياسات)
            // العطور غالباً بلا قياسات؛ الماركة فقط تهمّ الفلاتر
            $prod['brand'] = $prod['brand'] ?? $this->guessBrand($prod['name'] ?? '');
            $prod['color'] = $prod['color'] ?? $this->guessColor($prod['name'] ?? ''); // تبقى آمنة لو في ألوان
            $prod['sizes'] = array_values(array_map(fn($s) => (string)$s, $prod['sizes'] ?? []));
            $all[] = $prod;
        }
    }

    return $all;
}

    private function pretty(string $slug): string
    {
        return ucwords(str_replace('-', ' ', $slug));
    }

    /** يجمّع كل المنتجات تحت shoes/men (أو أي prefix) */
/**
 * يجمع المنتجات من demoProducts() لعدة مسارات مبنية على prefix
 * ينفع للأحذية والملابس بنفس الأسلوب.
 */
private function aggregateProducts(string $prefix): array
{
    $all = [];

    // أحذية
    $shoesMen = [
        'shoes/men/sport',
        'shoes/men/formal',
        'shoes/men/boots',
        'shoes/men/casual',
        'shoes/men/topsider',
        'shoes/men/medical',
        'shoes/men/sandals',
    ];

    $shoesWomen = [
        'shoes/women/sport',
        'shoes/women/boots',
        'shoes/women/heels',
        'shoes/women/medical',
        'shoes/women/bridal',
        'shoes/women/casual',
        'shoes/women/sandals',
    ];

    $shoesKids = [
        'shoes/kids', // أو 'shoes/kids/sport'.. حسب ما عندك في demoProducts()
    ];

    // ملابس (بنفس الفروع اللي عندك في الشجرة)
    $clothingMen = [
        'clothing/men/jeans',
        'clothing/men/pants',
        'clothing/men/sport',
        'clothing/men/shorts',
        'clothing/men/shirts',
        'clothing/men/tshirts',
        'clothing/men/pajamas',
        'clothing/men/jackets',
        'clothing/men/underwear',
    ];

    $clothingWomen = [
        'clothing/women/underwear',
        'clothing/women/homewear',
        'clothing/women/pajamas',
        'clothing/women/jackets',
        'clothing/women/tops',
        'clothing/women/abayas',
        'clothing/women/dresses',
    ];

    $clothingKids = [
        'clothing/kids/sets',
        'clothing/kids/tops',
        'clothing/kids/dresses',
        'clothing/kids/jackets',
        'clothing/kids/bottoms',
        'clothing/kids/underwear',
        'clothing/kids/blankets',
    ];
    

    // أي prefix → شو المسارات اللي بدنا نجمعها؟
    $paths = match ($prefix) {
        // أحذية
        'shoes/men'   => $shoesMen,
        'shoes/women' => $shoesWomen,
        'shoes/kids'  => $shoesKids,
        'shoes'       => array_merge($shoesMen, $shoesWomen, $shoesKids),

        // ملابس
        'clothing/men'   => $clothingMen,
        'clothing/women' => $clothingWomen,
        'clothing/kids'  => $clothingKids,
        'clothing'       => array_merge($clothingMen, $clothingWomen, $clothingKids),

        default => [],
    };

    foreach ($paths as $p) {
        foreach ($this->demoProducts($p) as $prod) {
            // نكمل بيانات الفلاتر (زي ما كنت تعمل)
            $prod['brand'] = $prod['brand'] ?? $this->guessBrand($prod['name'] ?? '');
            $prod['color'] = $prod['color'] ?? $this->guessColor($prod['name'] ?? '');
            $prod['sizes'] = array_values(array_map(fn($s) => (string)$s, $prod['sizes'] ?? []));
            $all[] = $prod;
        }
    }

    return $all;
}
// CategoryController.php

public function findDemoProductBySlug(string $slug): ?array
{
    // كل المسارات اللي عندك داتا لها في demoProducts()
    $paths = [
        // أحذية رجال
        'shoes/men/sport','shoes/men/formal','shoes/men/boots','shoes/men/casual',
        'shoes/men/topsider','shoes/men/medical','shoes/men/sandals',

        // أحذية نساء
        'shoes/women/sport','shoes/women/boots','shoes/women/heels','shoes/women/medical',
        'shoes/women/bridal','shoes/women/casual','shoes/women/sandals',

        // أحذية أطفال (أو فروعها)
        'shoes/kids',

        // ملابس رجال
        'clothing/men/jeans','clothing/men/pants','clothing/men/sport','clothing/men/shorts',
        'clothing/men/shirts','clothing/men/tshirts','clothing/men/pajamas',
        'clothing/men/jackets','clothing/men/underwear',

        // ملابس نساء
        'clothing/women/underwear','clothing/women/homewear','clothing/women/pajamas',
        'clothing/women/jackets','clothing/women/tops','clothing/women/abayas',
        'clothing/women/dresses',

        // ملابس أطفال
        'clothing/kids/sets','clothing/kids/tops','clothing/kids/dresses',
        'clothing/kids/jackets','clothing/kids/bottoms','clothing/kids/underwear',
        'clothing/kids/blankets',
    ];

    foreach ($paths as $p) {
        foreach ($this->demoProducts($p) as $prod) {
            if (($prod['slug'] ?? null) === $slug) {
                // ممكن تضيف department/gender للفائدة
                $prod['department'] = str_starts_with($p, 'shoes') ? 'shoes' : 'clothing';
                $prod['gender'] = str_contains($p, '/men/') ? 'men' :
                                  (str_contains($p, '/women/') ? 'women' :
                                  (str_contains($p, '/kids/') ? 'kids' : null));
                return $prod;
            }
        }
    }
    return null;
}


    /** يبني بيانات الفلاتر (ماركات/ألوان/قياسات) مع العدّادات */
    private function buildFilters(\Illuminate\Support\Collection $products): array
    {
        $brands = [];
        $colors = [];
        $sizes  = [];
        foreach ($products as $p) {
            if (!empty($p['brand'])) $brands[$p['brand']] = ($brands[$p['brand']] ?? 0) + 1;
            if (!empty($p['color'])) $colors[$p['color']] = ($colors[$p['color']] ?? 0) + 1;
            foreach (($p['sizes'] ?? []) as $s) {
                $sizes[(string)$s] = ($sizes[(string)$s] ?? 0) + 1;
            }
        }
        ksort($brands); ksort($colors); ksort($sizes, SORT_NATURAL);
        return ['brands' => $brands, 'colors' => $colors, 'sizes' => $sizes];
    }

    /** استنتاج ماركة من الاسم (بسيط مناسب للديمو) */
    private function guessBrand(string $name): ?string
    {
        $map = [
            'adidas'   => 'Adidas',
            'puma'     => 'Puma',
            'skechers' => 'Skechers',
            'hush'     => 'Hush Puppies',
            'diadora'  => 'Diadora',
            'hi-tec'   => 'HI-TEC',
            'reebok'   => 'Reebok',
            'vans'     => 'Vans',
            'nike'     => 'Nike',
            'leather'  => 'Leather',
            'جلد'      => 'Leather',
            'golf'     => 'GOLF & HORSE',
            'horse'    => 'GOLF & HORSE',
            'nautica' => 'Nautica',
        'rasasi'  => 'Rasasi', 'dareej' => 'Rasasi',
        'bogart'  => 'Jacques Bogart', 'silver scent' => 'Jacques Bogart',
        'armaf'   => 'Armaf', 'club de nuit' => 'Armaf',
        'ajmal'   => 'Ajmal',
        'arabiyat'=> 'Arabiyat',
        'lattafa' => 'Lattafa',
        'rue broca' => 'Rue Broca', 'hooked' => 'Rue Broca',
        'awaan'   => 'Awaan',
        'maharjan'=> 'Maharjan', 'mahrajan'=>'Maharjan',
        ];
        $low = mb_strtolower($name);
        foreach ($map as $k => $brand) {
            if (str_contains($low, $k)) return $brand;
        }
        return 'Generic';
    }

    /** استنتاج اللون من الاسم */
    private function guessColor(string $name): ?string
    {
        $pairs = [
            'أبيض' => 'White','white'=>'White',
            'أسود' => 'Black','black'=>'Black',
            'رمادي'=>'Grey','gray'=>'Grey','grey'=>'Grey',
            'بني'  => 'Brown','brown'=>'Brown',
            'عسلي'=>'Beige','beige'=>'Beige',
            'أزرق' => 'Blue','blue'=>'Blue','navy'=>'Navy',
            'أحمر' => 'Red','red'=>'Red',
            'أخضر' => 'Green','green'=>'Green',
            'زيتي' => 'Olive','olive'=>'Olive',
        ];
        $low = mb_strtolower($name);
        foreach ($pairs as $k => $v) {
            if (str_contains($low, mb_strtolower($k))) return $v;
        }
        return null;
    }

    /** بيانات تجريبية */
public function demoProducts(string $path): array
    {
        $ph = '/assets/img/placeholder.png';
        $all = [

            // رياضي
            'shoes/men/sport' => [
                [
                    'name'      => "adidas Men's Ultimashow 2.0 Shoes - Grey",
                    'slug'      => 'adidas-ultimashow-2-grey',
                    'price'     => 249.99,
                    'old_price' => 280,
                    'image'     => '/assets/img/demo/adidas-men-s-jogit-shoes-black.jpg' ?: $ph,
                    'sizes'     => ['40','41','42','43','44'],
                ],
                [
                    'name'      => "adidas Men's Jogit Shoes - White",
                    'slug'      => 'adidas-jogit-white',
                    'price'     => 249.99,
                    'old_price' => 280,
                    'image'     => '/assets/img/demo/adidas-men-s-jogit-shoes-white.jpg' ?: $ph,
                    'sizes'     => ['40','41','42','43','44','45'],
                ],
                [
                    'name'      => "adidas Men's Jogit Shoes - Grey",
                    'slug'      => 'adidas-jogit-Grey',
                    'price'     => 249.99,
                    'old_price' => 280,
                    'image'     => '/assets/img/demo/adidas-men-s-ultimashow-20-shoes-grey.jpg' ?: $ph,
                    'sizes'     => ['40','41','42','43','44','45'],
                ],
                [
                    'name'      => "حذاء كاجوال رجالي أبيض",
                    'slug'      => 'casual-white-men',
                    'price'     => 32.99,
                    'old_price' => 80,
                    'image'     => '/assets/img/demo/حذاء-رياضي-للرجال-لون-أبيض.jpg' ?: $ph,
                    'sizes'     => ['39','40','41','42','43','44','45'],
                ],
                [
                    'name'      => "حذاء كاجوال رجالي ابيض و أسود",
                    'slug'      => 'casual-black-white-men',
                    'price'     => 33.00,
                    'old_price' => 80,
                    'image'     => '/assets/img/demo/حذاء-رياضي-للرجال-لون-أبيض-و-أسود.jpg' ?: $ph,
                    'sizes'     => ['39','40','41','42','43','44','45'],
                ],
                [
                    'name'      => "حذاء رياضي محير ولادي لون كحلي ورمادي",
                    'slug'      => 'blue-sport-men',
                    'price'     => 15.99,
                    'old_price' => 70,
                    'image'     => '/assets/img/demo/حذاء-رياضي-للرجال-لون-كحلي-ورمادي.jpg' ?: $ph,
                    'sizes'     => ['37','38','39','40'],
                ],
            ],

            // رسمية
            'shoes/men/formal' => [
                ['name'=>'حذاء كلاسيك رجالي جلد أسود - سادة','slug'=>'mens-formal-black-plain','price'=>199.00,'old_price'=>240,'image'=>'/assets/img/demo/formal-black-plain.jpg','sizes'=>['40','41','42','43','44']],
                ['name'=>'حذاء رسمي جلد طبيعي بني','slug'=>'mens-formal-brown-leather','price'=>219.00,'old_price'=>260,'image'=>'/assets/img/demo/formal-brown.jpg','sizes'=>['40','41','42','43']],
                ['name'=>'لوفر رجالي كلاسيك — أسود','slug'=>'mens-loafer-classic-black','price'=>179.00,'old_price'=>200,'image'=>'/assets/img/demo/formal-loafer-black.jpg','sizes'=>['41','42','43','44']],
                ['name'=>'أوكسفورد رباط — جلد أسود لامع','slug'=>'mens-oxford-black-shiny','price'=>249.00,'old_price'=>299,'image'=>'/assets/img/demo/formal-oxford-shiny.jpg','sizes'=>['40','41','42','43','44']],
                ['name'=>'أوكسفورد رباط — جلد بني داكن','slug'=>'mens-oxford-brown','price'=>239.00,'old_price'=>280,'image'=>'/assets/img/demo/formal-oxford-brown.jpg','sizes'=>['40','41','42','43','44','45']],
                ['name'=>'حذاء مريح للعمل بطبقة مبطنة','slug'=>'mens-formal-comfy','price'=>169.00,'old_price'=>190,'image'=>'/assets/img/demo/formal-comfy.jpg','sizes'=>['40','41','42','43']],
                ['name'=>'لوفر سليب-أون بني — نعال مريح','slug'=>'mens-loafer-brown-slipon','price'=>189.00,'old_price'=>230,'image'=>'/assets/img/demo/formal-loafer-brown.jpg','sizes'=>['40','41','42','43','44']],
                ['name'=>'حذاء رسمي أسود — مقدّمة مبرومة','slug'=>'mens-formal-black-rounded','price'=>209.00,'old_price'=>250,'image'=>'/assets/img/demo/formal-black-rounded.jpg','sizes'=>['41','42','43','44']],
            ],

            // بسطار
            'shoes/men/boots' => [
                ['name'=>'بسطار للرجال لون عسلي','slug'=>'mens-boots-honey-1','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/boots-honey-1.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'بسطار للرجال لون بني','slug'=>'mens-boots-brown-1','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/boots-brown-1.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'بسطار للرجال لون أسود','slug'=>'mens-boots-black-1','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/boots-black-1.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'بسطار جلد ساق طويل للرجال — لون أسود ونعل بني','slug'=>'mens-long-boot-black-brownsole','price'=>44.00,'old_price'=>100,'image'=>'/assets/img/demo/boots-long-black.jpg','sizes'=>['44','43','42','41','40']],
                ['name'=>'بسطار جلد ساق طويل للرجال — لون بني','slug'=>'mens-long-boot-brown','price'=>44.00,'old_price'=>100,'image'=>'/assets/img/demo/boots-long-brown.jpg','sizes'=>['47','46','45','44','43','42','41','40']],
                ['name'=>'بسطار للرجال لون عسلي','slug'=>'mens-boots-honey-2','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/boots-honey-2.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'بسطار للرجال لون أسود (سليب-أون)','slug'=>'mens-boots-black-2','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/boots-black-2.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'بسطار للرجال لون بني','slug'=>'mens-boots-brown-2','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/boots-brown-2.jpg','sizes'=>['45','44','43','42','41','40']],
            ],

            // كاجوال
            'shoes/men/casual' => [
                ['name'=>'حذاء كاجوال جلد موديل 5555/5N R من جولف أند هورس — لون عسلي','slug'=>'casual-5555-5n-honey','price'=>169.99,'old_price'=>220,'image'=>'/assets/img/demo/casual-5555-5n-honey.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال جلد موديل 5556/5N R من جولف أند هورس — لون عسلي','slug'=>'casual-5556-5n-honey','price'=>169.99,'old_price'=>220,'image'=>'/assets/img/demo/casual-5556-5n-honey.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال جلد موديل 88/2G R من جولف أند هورس للرجال — لون بني','slug'=>'casual-88-2g-brown','price'=>179.99,'old_price'=>250,'image'=>'/assets/img/demo/casual-88-2g-brown.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال شبابي لون أسود (قماش)','slug'=>'casual-young-black-canvas','price'=>15.99,'old_price'=>50,'image'=>'/assets/img/demo/casual-young-black.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال طبي جلد بدون رباط — لون أسود','slug'=>'casual-medical-nolace-black','price'=>222.00,'old_price'=>260,'image'=>'/assets/img/demo/casual-medical-nolace-black.jpg','sizes'=>['48','47','46','45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال للرجال لون أسود (سليب-أون)','slug'=>'casual-slipon-black','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/casual-slipon-black.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال للرجال لون زيتي','slug'=>'casual-slipon-brown','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/casual-slipon-brown.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'حذاء كاجوال للرجال لون عسلي','slug'=>'casual-slipon-honey','price'=>119.99,'old_price'=>150,'image'=>'/assets/img/demo/casual-slipon-honey.jpg','sizes'=>['45','44','43','42','41','40']],
            ],

            // توبي سايدر
            'shoes/men/topsider' => [
                ['name'=>'توب سايدر شبابي — أبيض','slug'=>'topsider-youth-white','price'=>12.99,'old_price'=>50,'image'=>'/assets/img/demo/topsider-white.jpg','sizes'=>['42','41','40']],
                ['name'=>'حذاء فانت أونتشك 44 دي اكس — رمادي غامق','slug'=>'vans-authentic-44dx-grey','price'=>129.99,'old_price'=>390,'image'=>'/assets/img/demo/topsider-vans-grey.jpg','sizes'=>['41','40']],
                ['name'=>'حذاء جلد طبيعي رجالي — أسود','slug'=>'topsider-leather-black','price'=>77.00,'old_price'=>100,'image'=>'/assets/img/demo/topsider-leather-black.jpg','sizes'=>['40','39']],
                ['name'=>'حذاء جلد كاجوال رجالي — أسود','slug'=>'topsider-casual-black','price'=>49.99,'old_price'=>100,'image'=>'/assets/img/demo/topsider-casual-black.jpg','sizes'=>['44','43','42','41']],
                ['name'=>'توب سايدر شبابي — رمادي','slug'=>'topsider-youth-grey','price'=>12.99,'old_price'=>50,'image'=>'/assets/img/demo/topsider-grey.jpg','sizes'=>['42','41']],
                ['name'=>'توب سايدر شبابي — أسود','slug'=>'topsider-youth-black','price'=>12.99,'old_price'=>50,'image'=>'/assets/img/demo/topsider-black.jpg','sizes'=>['42','41']],
                ['name'=>'توب سايدر شبابي — أحمر غامق','slug'=>'topsider-youth-red1','price'=>12.99,'old_price'=>50,'image'=>'/assets/img/demo/topsider-red1.jpg','sizes'=>['42','41']],
                ['name'=>'توب سايدر شبابي — أحمر','slug'=>'topsider-youth-red2','price'=>12.99,'old_price'=>50,'image'=>'/assets/img/demo/topsider-red2.jpg','sizes'=>['42','41']],
            ],

            // طبية
            'shoes/men/medical' => [
                ['name'=>'زوج جوارب سيليكون طبية من Relax Foot','slug'=>'relax-foot-silicon-socks','price'=>9.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-relax-foot.jpg'],
                ['name'=>'جوارب كعب سيليكون لمعالجة التشققات','slug'=>'silicon-heel-socks','price'=>9.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-heel-cracks.jpg'],
                ['name'=>'زوج ضبان كعب سيليكون طبي — أزرق/برتقالي','slug'=>'silicon-heel-insoles-blue','price'=>9.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-heel-blue.jpg'],
                ['name'=>'زوج ضبان كعب سيليكون طبي — شفاف/أزرق','slug'=>'silicon-heel-insoles-clear','price'=>9.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-heel-clear.jpg'],
                ['name'=>'كعب جلد وفوم طبي لأوجاع الكعب والوقوف الطويل','slug'=>'leather-foam-heel','price'=>21.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-leather-foam.jpg','sizes'=>['35-37']],
                ['name'=>'زوج ضبان كعب سيليكون طبي — أخضر/أصفر','slug'=>'silicon-heel-insoles-green','price'=>9.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-heel-green.jpg'],
                ['name'=>'جبيرة سيليكون لتصحيح إبهام القدم','slug'=>'silicon-bunion-corrector','price'=>9.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-bunion-silicon.jpg'],
                ['name'=>'مشد لتصحيح انحراف إبهام القدم','slug'=>'bunion-corrector-brace','price'=>11.99,'old_price'=>30,'image'=>'/assets/img/demo/medical-bunion-brace.jpg'],
            ],

            // صنادل
            'shoes/men/sandals' => [
                ['name'=>"adidas Men's ZNSORY Sandals - Beige",'slug'=>'adidas-znsory-beige','price'=>199.99,'old_price'=>230,'image'=>'/assets/img/demo/sandals-znsory-beige.jpg','sizes'=>['46','44','43','42','41','40']],
                ['name'=>"adidas Men's ZNSORY Sandals - Black",'slug'=>'adidas-znsory-black','price'=>199.99,'old_price'=>230,'image'=>'/assets/img/demo/sandals-znsory-black.jpg','sizes'=>['46','44','43','42','41','40']],
                ['name'=>"adidas Men's Adilette Comfort Slides - White",'slug'=>'adilette-comfort-white','price'=>139.99,'old_price'=>160,'image'=>'/assets/img/demo/sandals-adilette-white.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>"adidas Men's Adilette Comfort Slides - Black",'slug'=>'adilette-comfort-black','price'=>139.99,'old_price'=>160,'image'=>'/assets/img/demo/sandals-adilette-black.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>'adidas Men’s Adilette Clog 2.0 Sandals - Beige','slug'=>'adilette-clog-beige','price'=>179.99,'old_price'=>200,'image'=>'/assets/img/demo/sandals-adilette-clog-beige.jpg','sizes'=>['46','45','44','43','42','41','40']],
                ['name'=>'P-1-207777 حذاء جلد طبي موديل من جولف أند هورس للرجال','slug'=>'p1-207777-medical-clog','price'=>119.99,'old_price'=>180,'image'=>'/assets/img/demo/sandals-medical-clog-black.jpg','sizes'=>['46','45','44','43','42','41','40','38']],
                ['name'=>'PUMA DIVECAT V2 LITE Slides - Black','slug'=>'puma-divecat-black','price'=>89.99,'old_price'=>100,'image'=>'/assets/img/demo/sandals-puma-divecat-black.jpg','sizes'=>['46','45','44','43','42','40.5']],
                ['name'=>'PUMA DIVECAT V2 LITE Slides - Navy','slug'=>'puma-divecat-navy','price'=>89.99,'old_price'=>100,'image'=>'/assets/img/demo/sandals-puma-divecat-navy.jpg','sizes'=>['46','45','44','43','42','40.5']],

                ['name'=>'حفايه جلد طبيعي للرجال لون بني','slug'=>'leather-sandal-brown-a','price'=>49.99,'old_price'=>80,'image'=>'/assets/img/demo/sandals-leather-brown-a.jpg','sizes'=>['46','44','42','41','40']],
                ['name'=>'حفايه جلد طبيعي للرجال لون بني','slug'=>'leather-sandal-brown-b','price'=>49.99,'old_price'=>80,'image'=>'/assets/img/demo/sandals-leather-brown-b.jpg','sizes'=>['46','45','44','43','41','40']],
                ['name'=>'حفايه جلد طبيعي للرجال لون بني','slug'=>'leather-sandal-brown-c','price'=>54.99,'old_price'=>80,'image'=>'/assets/img/demo/sandals-leather-brown-c.jpg','sizes'=>['42','41','40','39','38','37','36','45','44','43']],
                ['name'=>'شِبشِب جلد طبيعي للرجال لون بني','slug'=>'leather-slide-brown-a','price'=>54.99,'old_price'=>80,'image'=>'/assets/img/demo/slides-leather-brown-a.jpg','sizes'=>['41','40','39','38','37','36']],
                ['name'=>"Skechers Mens' Tresmen - Ryer Sandal",'slug'=>'skechers-tresmen-ryer','price'=>189.99,'old_price'=>220,'image'=>'/assets/img/demo/sandals-skechers-ryer.jpg','sizes'=>['45','44','43','42','41']],
                ['name'=>"Skechers Women's Active Graceful - The Finish Slide",'slug'=>'skechers-active-graceful-finish','price'=>159.99,'old_price'=>200,'image'=>'/assets/img/demo/slides-skechers-graceful.jpg','sizes'=>['40','39','38.5','38','37.5','37','36.5']],
                ['name'=>'شِبشِب جلد طبيعي لون بني','slug'=>'leather-slide-brown-b','price'=>54.99,'old_price'=>80,'image'=>'/assets/img/demo/slides-leather-brown-b.jpg','sizes'=>['45','44','43','42','41','40']],
                ['name'=>'شِبشِب جلد طبيعي للرجال لون بني','slug'=>'leather-slide-brown-c','price'=>54.99,'old_price'=>80,'image'=>'/assets/img/demo/slides-leather-brown-c.jpg','sizes'=>['45','44','43','42','41','40']],
            ],




// ===== أحذية نسائية "رياضية"
'shoes/women/sport' => [
    [
        'name'      => "Skechers Women's Ultra Flex - Harmonious Shoes (Black)",
        'slug'      => 'w-skechers-ultra-flex-black',
        'price'     => 259.99,
        'old_price' => 300,
        'image'     => '/assets/img/demo/women-skechers-ultra-flex-black.jpg',
        'sizes'     => ['36','37','38','38.5','39','40'],
    ],
    [
        'name'      => "Skechers Women's Ultra Flex - Harmonious Shoes (White)",
        'slug'      => 'w-skechers-ultra-flex-white',
        'price'     => 259.99,
        'old_price' => 300,
        'image'     => '/assets/img/demo/women-skechers-ultra-flex-white.jpg',
        'sizes'     => ['36','37','38','38.5','39','40'],
    ],
    [
        'name'      => 'Reebok Royal Complete – White/Green',
        'slug'      => 'w-reebok-royal-complete-white-green',
        'price'     => 199.99,
        'old_price' => 400,
        'image'     => '/assets/img/demo/women-reebok-royal-complete-white-green.jpg',
        'sizes'     => ['35','35.5','36','36.5','37','37.5','38','39','40','40.5'],
    ],
    [
        'name'      => 'Skechers Smooth Street - Steady-Zip Shoes - White',
        'slug'      => 'w-skechers-smooth-street-white',
        'price'     => 149.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/women-skechers-smooth-street-white.jpg',
        'sizes'     => ['35','36','36.5','37','37.5','38','38.5','39','40'],
    ],
    [
        'name'      => 'حذاء يومي مريح نسائي - بيج',
        'slug'      => 'w-daily-slipon-beige',
        'price'     => 32.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-daily-slipon-beige.jpg',
        'sizes'     => ['36','37','38','39','40'],
    ],
    [
        'name'      => 'حذاء رياضي نسائي أبيض',
        'slug'      => 'w-casual-sport-white',
        'price'     => 32.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-sport-white.jpg',
        'sizes'     => ['36','37','38','39','40'],
    ],
    [
        'name'      => 'حذاء رياضي نسائي كحلي/رمادي',
        'slug'      => 'w-sport-navy-grey',
        'price'     => 15.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/women-sport-navy-grey.jpg',
        'sizes'     => ['36','37','38','39','40'],
    ],
    [
        'name'      => 'حذاء رياضي نسائي أسود/أبيض',
        'slug'      => 'w-sport-black-white',
        'price'     => 33.00,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-sport-black-white.jpg',
        'sizes'     => ['36','37','38','39','40'],
    ],
],


'shoes/women/boots' => [
    [
        'name'      => 'بسطار للنساء لون أسود',
        'slug'      => 'women-boots-black-zip',
        'price'     => 119.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/women-boots-black-zip.jpg',
        'sizes'     => ['41'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'بسطار للنساء لون عسلي',
        'slug'      => 'women-boots-honey-zip',
        'price'     => 119.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/women-boots-honey-zip.jpg',
        'sizes'     => ['40','39'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Beige',
    ],
    [
        'name'      => 'جزمة مع كعب للنساء لون أسود',
        'slug'      => 'women-ankle-heel-black',
        'price'     => 119.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/women-ankle-heel-black.jpg',
        'sizes'     => ['39','38','37','36'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'حذاء شموه ساق طويل بسحاب جانبي للنساء لون عسلي',
        'slug'      => 'women-suede-long-camel',
        'price'     => 44.00,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-suede-long-camel.jpg',
        'sizes'     => ['38','37','36'],
        'brand'     => 'Rock',
        'color'     => 'Beige',
    ],
    [
        'name'      => 'جزمة كعب ونقشة جلد أفعى ساق طويل للنساء لون عسلي',
        'slug'      => 'women-long-snake-honey',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-snake-honey.jpg',
        'sizes'     => ['39','38','37','36'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Beige',
    ],
    [
        'name'      => 'جزمة جلد بكعب عالي للنساء لون أسود',
        'slug'      => 'women-long-heel-black',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-heel-black.jpg',
        'sizes'     => ['43','39','36'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'بسطار للنساء لون أسود',
        'slug'      => 'women-lace-boots-black',
        'price'     => 119.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/women-lace-boots-black.jpg',
        'sizes'     => ['38'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'بسطار للنساء لون عسلي',
        'slug'      => 'women-lace-boots-honey',
        'price'     => 119.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/women-lace-boots-honey.jpg',
        'sizes'     => ['38'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Beige',
    ],


    [
        'name'      => 'جزمة ساق متوسط الطول للنساء لون أبيض',
        'slug'      => 'women-mid-boots-white',
        'price'     => 24.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-mid-boots-white.jpg',
        'sizes'     => ['39','38'],
        'brand'     => 'Sami Boutique',
        'color'     => 'White',
    ],
    [
        'name'      => 'جزمة مخمل ساق طويل للنساء لون أسود',
        'slug'      => 'women-long-velvet-black',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-velvet-black.jpg',
        'sizes'     => ['39'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'جزمة جلد بكعب ساق طويل للنساء لون أسود',
        'slug'      => 'women-long-heel-leather-black',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-heel-leather-black.jpg',
        'sizes'     => ['40','39','38','37','36'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'جزمة جلد بكعب ساق طويل للنساء لون مموج أسود ورمادي',
        'slug'      => 'women-long-heel-leather-grey-pattern',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-heel-leather-grey-pattern.jpg',
        'sizes'     => ['41','40','39'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Grey',
    ],
    [
        'name'      => 'جزمة مخمل ساق طويل للنساء لون أسود',
        'slug'      => 'women-long-velvet-black-2',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-velvet-black-2.jpg',
        'sizes'     => ['39','38','37','36'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'جزمة جلد ساق طويل للنساء لون أسود',
        'slug'      => 'women-long-leather-black',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-leather-black.jpg',
        'sizes'     => ['39','38','37'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Black',
    ],
    [
        'name'      => 'جزمة مخمل ساق طويل للنساء لون رمادي',
        'slug'      => 'women-long-velvet-grey',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-velvet-grey.jpg',
        'sizes'     => ['39','38'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Grey',
    ],
    [
        'name'      => 'جزمة جلد ساق طويل للركبة للنساء لون رمادي',
        'slug'      => 'women-long-leather-knee-grey',
        'price'     => 77.00,
        'old_price' => 140,
        'image'     => '/assets/img/demo/women-long-leather-knee-grey.jpg',
        'sizes'     => ['37'],
        'brand'     => 'Sami Boutique',
        'color'     => 'Grey',
    ],

],

'shoes/women/heels' => [
    [
        'name'      => 'كندرة جلد كعب نسائي — لون بيج',
        'slug'      => 'women-heel-beige-strap',
        'price'     => 49.99,
        'old_price' => 65,
        'image'     => '/assets/img/demo/women-heel-beige-strap.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كندرة جلد كعب نسائي — لون أبيض',
        'slug'      => 'women-heel-white-strap',
        'price'     => 49.99,
        'old_price' => 65,
        'image'     => '/assets/img/demo/women-heel-white-strap.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كندرة جلد كعب مسمار للنساء — أسود',
        'slug'      => 'women-stiletto-heel-black',
        'price'     => 55.00,
        'old_price' => 70,
        'image'     => '/assets/img/demo/women-stiletto-heel-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كندرة جلد طبية نسائية — أسود',
        'slug'      => 'women-medical-heel-black',
        'price'     => 49.99,
        'old_price' => 65,
        'image'     => '/assets/img/demo/women-medical-heel-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي بكعب — لون بيج',
        'slug'      => 'women-mule-heel-beige',
        'price'     => 55.00,
        'old_price' => 70,
        'image'     => '/assets/img/demo/women-mule-heel-beige.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي بكعب — لون أبيض',
        'slug'      => 'women-mule-heel-white',
        'price'     => 55.00,
        'old_price' => 70,
        'image'     => '/assets/img/demo/women-mule-heel-white.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كندرة نسائية كعب مربّع — أسود',
        'slug'      => 'women-square-heel-black',
        'price'     => 55.00,
        'old_price' => 70,
        'image'     => '/assets/img/demo/women-square-heel-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كندرة جلد كعب — أسود',
        'slug'      => 'women-heel-black-bow',
        'price'     => 49.99,
        'old_price' => 65,
        'image'     => '/assets/img/demo/women-heel-black-bow.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
],

// ===== أحذية نسائية "طبي"
'shoes/women/medical' => [
    [
        'name'      => 'بابوج ستاتي طبي — لون بيج',
        'slug'      => 'women-medical-mule-peach',
        'price'     => 29.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/women-medical-mule-peach.jpg',
        'sizes'     => ['36','37','38','40','41'],
    ],
    [
        'name'      => 'بابوج طبي — لون كحلي',
        'slug'      => 'women-medical-mule-navy',
        'price'     => 55.00,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-medical-mule-navy.jpg',
        'sizes'     => ['36','37','38','39','40','41','42'],
    ],
    [
        'name'      => 'بابوج ستاتي طبي — لون سكري',
        'slug'      => 'women-medical-mule-cream',
        'price'     => 55.00,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-medical-mule-cream.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'صندل ستاتي طبي — أسود (سلسلة)',
        'slug'      => 'women-medical-sandal-black-studs',
        'price'     => 111.00,
        'old_price' => 180,
        'image'     => '/assets/img/demo/women-medical-sandal-black-studs.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي طبي — لون عسلي (حزامين ڤلكرو)',
        'slug'      => 'women-medical-doublestrap-honey',
        'price'     => 69.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-medical-doublestrap-honey.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي طبي — لون أبيض (حزامين ڤلكرو)',
        'slug'      => 'women-medical-doublestrap-white',
        'price'     => 69.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-medical-doublestrap-white.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي طبي — بيج فاتح (حزامين ڤلكرو)',
        'slug'      => 'women-medical-doublestrap-beige',
        'price'     => 69.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-medical-doublestrap-beige.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي طبي — أسود (فيونكة أمامية)',
        'slug'      => 'women-medical-mule-black-bow',
        'price'     => 29.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/women-medical-mule-black-bow.jpg',
        'sizes'     => ['36','37','38','39','40'],
    ],
],


// ===== أحذية نسائية "Bridal"
'shoes/women/bridal' => [
    [
        'name'      => 'حذاء باليه للنساء لون أخضر',
        'slug'      => 'women-bridal-ballet-green',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-ballet-green.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء زخاف للنساء لون أسود (شبكي)',
        'slug'      => 'women-bridal-loafer-black-1',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-loafer-black-1.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء زخاف للنساء لون أسود (مفرغ)',
        'slug'      => 'women-bridal-loafer-black-2',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-loafer-black-2.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء باليه للنساء لون خمري',
        'slug'      => 'women-bridal-ballet-maroon',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-ballet-maroon.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء باليه للنساء لون مشمشي',
        'slug'      => 'women-bridal-ballet-peach',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-ballet-peach.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء زخاف للنساء لون أحمر',
        'slug'      => 'women-bridal-loafer-red',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-loafer-red.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء باليه للنساء لون أسود (ترتر)',
        'slug'      => 'women-bridal-ballet-black',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-ballet-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حذاء زخاف للنساء لون خمري',
        'slug'      => 'women-bridal-loafer-maroon',
        'price'     => 16.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/bridal-loafer-maroon.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
],





// ===== أحذية نسائية "كاجوال"
'shoes/women/casual' => [
    [
        'name'      => 'كِندرة ستياني جلد للنساء — أسود',
        'slug'      => 'women-casual-black-plain',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-black-plain.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني حزام لصق للنساء — أسود',
        'slug'      => 'women-casual-strap-black',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-strap-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني حزام لصق للنساء — بيج',
        'slug'      => 'women-casual-strap-beige',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-strap-beige.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني جلد برباط للنساء — أسود',
        'slug'      => 'women-casual-lace-perf-black',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-lace-perf-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني جلد للنساء — عسلي',
        'slug'      => 'women-casual-buckle-sandal-brown',
        'price'     => 44.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-buckle-sandal-brown.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني جلد بحزام مطاطي — بيج',
        'slug'      => 'women-casual-elastic-beige',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-elastic-beige.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني جلد بحزام مطاطي — أسود',
        'slug'      => 'women-casual-elastic-black',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-elastic-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'كِندرة ستياني جلد للنساء — أسود (سليب-أون)',
        'slug'      => 'women-casual-slipon-black',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-casual-slipon-black.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
],







// ===== أحذية نسائية - صنادل
'shoes/women/sandals' => [
    [
        'name'      => 'حفايه طبية ولادي محير لون بني',
        'slug'      => 'women-sandal-kids-med-brown',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-sandal-kids-med-brown.jpg',
        'sizes'     => ['29','30','31','32','33','34','35','36','37','38','39','40'],
    ],
    [
        'name'      => "Skechers Women's Active Graceful Slide",
        'slug'      => 'skechers-women-active-graceful-slide',
        'price'     => 179.99,
        'old_price' => 220,
        'image'     => '/assets/img/demo/skechers-women-active-graceful-slide.jpg',
        'sizes'     => ['36','37','37.5','38','38.5','39','40'],
    ],
    [
        'name'      => 'صندل ستاتي طبي — أسود',
        'slug'      => 'women-medical-sandal-black-studs',
        'price'     => 111.00,
        'old_price' => 180,
        'image'     => '/assets/img/demo/women-medical-sandal-black-studs.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'بابوج ستاتي مفتوح لون بني فاتح',
        'slug'      => 'women-open-mule-tan',
        'price'     => 24.99,
        'old_price' => 35,
        'image'     => '/assets/img/demo/women-open-mule-tan.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حفاية جلد طبيعي ولدي لون بني',
        'slug'      => 'women-leather-slide-brown',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-leather-slide-brown.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'صندل جلد طبيعي للنساء لون بني',
        'slug'      => 'women-natural-leather-sandal-brown-strap',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-natural-leather-sandal-brown-strap.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'صندل جلد طبيعي للنساء لون بني — موديل أربطة',
        'slug'      => 'women-natural-leather-sandal-brown-gladiator',
        'price'     => 69.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-natural-leather-sandal-brown-gladiator.jpg',
        'sizes'     => ['36','37','38','39','40','41'],
    ],
    [
        'name'      => 'حفاية جلد طبيعة ولدي لون بني',
        'slug'      => 'women-cork-slide-brown',
        'price'     => 39.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/women-cork-slide-brown.jpg',
        'sizes'     => ['33','34','35','36','37','38','39','40'],
    ],
],












// ===== أحذية أطفال (تظهر في /c/shoes/kids)
'shoes/kids' => [
    [
        'name'      => 'صندل أطفال ولادي مع لصق لون أسود وأخضر',
        'slug'      => 'kids-sandal-black-green-strap',
        'price'     => 44.00,
        'old_price' => 60,
        'image'     => '/assets/img/demo/kids-sandal-black-green-strap.jpg',
        'sizes'     => ['31','32','33','34','35','36'],
    ],
    [
        'name'      => 'حذاء رياضي محير ولادي لون كحلي ورمادي',
        'slug'      => 'kids-sport-mesh-navy-grey',
        'price'     => 15.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/kids-sport-mesh-navy-grey.jpg',
        'sizes'     => ['36','37','38','39','40'],
    ],
    [
        'name'      => 'بوت سبورت ولادي بشرطين (أبيض وكحلي)',
        'slug'      => 'kids-sneaker-2stripes-navy-white',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/kids-sneaker-2stripes-navy-white.jpg',
        'sizes'     => ['21','22','23','24','25','27'],
    ],
    [
        'name'      => 'بوت سبورت ولادي بشرِيط لصق لون أبيض',
        'slug'      => 'kids-sneaker-strap-white',
        'price'     => 34.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/kids-sneaker-strap-white.jpg',
        'sizes'     => ['26','27','28','29','30'],
    ],
    [
        'name'      => 'حذاء رياضي للأطفال والشباب — أبيض وأسود وأحمر ونعل أسود',
        'slug'      => 'kids-football-white-red-blacksole',
        'price'     => 19.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/kids-football-white-red-blacksole.jpg',
        'sizes'     => ['31','32','33','34','35','36','37','38','39','40','41','42'],
    ],
    [
        'name'      => 'حذاء رياضي للأطفال والشباب — أبيض وسكني وبرتقالي',
        'slug'      => 'kids-football-white-grey-orange',
        'price'     => 19.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/kids-football-white-grey-orange.jpg',
        'sizes'     => ['31','32','33','34','35','36','37','38','39','40','41','42'],
    ],
    [
        'name'      => 'حذاء رياضي للأطفال — أبيض وأسود وبرتقالي',
        'slug'      => 'kids-turf-white-black-orange',
        'price'     => 16.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/kids-turf-white-black-orange.jpg',
        'sizes'     => ['31','32','33','34','35','36','37','38','39','40','41','42'],
    ],
    [
        'name'      => 'Skechers Smooth Street - أحذية – Steady-Zip Shoes (أبيض)',
        'slug'      => 'skechers-smooth-street-steady-zip-white',
        'price'     => 149.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/skechers-smooth-street-steady-zip-white.jpg',
        'sizes'     => ['36','36.5','37','38','39','40'],
    ],
    [
        'name'      => "adidas Kids' Advantage Shoes - White",
        'slug'      => 'adidas-kids-advantage-white-1',
        'price'     => 129.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/adidas-kids-advantage-white-1.jpg',
        'sizes'     => ['20','21','22','23','23.5','24','25','26'],
    ],
    [
        'name'      => "adidas Womens' Samba OG Shoes - Beige",
        'slug'      => 'adidas-womens-samba-og-beige',
        'price'     => 339.99,
        'old_price' => 380,
        'image'     => '/assets/img/demo/adidas-womens-samba-og-beige.jpg',
        'sizes'     => ['36','37','37.3','38','38.7','39.3','40'],
    ],
    [
        'name'      => 'Reebok Wave Glider III Sandals (بناتي)',
        'slug'      => 'reebok-wave-glider-iii-pink',
        'price'     => 69.99,
        'old_price' => 130,
        'image'     => '/assets/img/demo/reebok-wave-glider-iii-pink.jpg',
        'sizes'     => ['21','23','24.5','25','26.5'],
    ],
    [
        'name'      => 'حذاء سكيتشرز جو رن 650 لون كحلي ونعل أبيض (أطفال)',
        'slug'      => 'skechers-gorun-650-kids-navy',
        'price'     => 88.00,
        'old_price' => 130,
        'image'     => '/assets/img/demo/skechers-gorun-650-kids-navy.jpg',
        'sizes'     => ['23'],
    ],
    [
        'name'      => "adidas Unisex RunFalcon 5 Shoes - Black",
        'slug'      => 'adidas-runfalcon-5-black',
        'price'     => 179.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/adidas-runfalcon-5-black.jpg',
        'sizes'     => ['36','36.7','37.3','38','38.7','39.3','40'],
    ],
    [
        'name'      => "adidas Unisex RunFalcon 5 Shoes - White",
        'slug'      => 'adidas-runfalcon-5-white',
        'price'     => 179.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/adidas-runfalcon-5-white.jpg',
        'sizes'     => ['36','36.7','37.3','38','38.7','39.3','40'],
    ],
    [
        'name'      => "adidas Unisex Ultrun 5 Shoes - Black",
        'slug'      => 'adidas-ultrun-5-black',
        'price'     => 239.99,
        'old_price' => 270,
        'image'     => '/assets/img/demo/adidas-ultrun-5-black.jpg',
        'sizes'     => ['36','36.7','37.3','38','38.7','39.3','40'],
    ],
    [
        'name'      => "adidas Kids' Advantage Shoes - White (نسخة أخرى)",
        'slug'      => 'adidas-kids-advantage-white-2',
        'price'     => 129.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/adidas-kids-advantage-white-2.jpg',
        'sizes'     => ['20','21','22','23','23.5','24','25','26'],
    ],
],






// ===== ملابس رجالي - Jeans (كل الموديلات الظاهرة في الصورة)
'clothing/men/jeans' => [
    // 1) بوي فِرند — أزرق غامق
    [
        'name'      => 'جينز موديل بوي فِرند سِرج عالي — بدون ليكار (أزرق غامق)',
        'slug'      => 'men-jeans-boyfriend-darkblue',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-boyfriend-darkblue.jpg',
        'sizes'     => ['30','31','32','33','34','36'],
    ],
    // 2) بوي فِرند — أزرق فاتح
    [
        'name'      => 'جينز موديل بوي فِرند سِرج عالي — بدون ليكار (أزرق فاتح)',
        'slug'      => 'men-jeans-boyfriend-lightblue',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-boyfriend-lightblue.jpg',
        'sizes'     => ['30','31'],
    ],
    // 3) بوي فِرند — كحلي
    [
        'name'      => 'جينز موديل بوي فِرند سِرج عالي — بدون ليكار (كحلي)',
        'slug'      => 'men-jeans-boyfriend-navy',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-boyfriend-navy.jpg',
        'sizes'     => ['30','31'],
    ],
    // 4) بوي فِرند — أزرق سماوي
    [
        'name'      => 'جينز موديل بوي فِرند سِرج عالي — بدون ليكار (أزرق سماوي)',
        'slug'      => 'men-jeans-boyfriend-skyblue',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-boyfriend-skyblue.jpg',
        'sizes'     => ['33','31'], // كما ظاهر على الكارد
    ],

    // 5) جينز خصر رباط (Gym/Jog) — أزرق فاتح
    [
        'name'      => 'جينز خصر رباط — بدون ليكار (أزرق فاتح)',
        'slug'      => 'men-jeans-jog-waist-lightblue',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-jog-waist-lightblue.jpg',
        'sizes'     => ['36','35','34','33','32','31','30'],
    ],
    // 6) جينز خصر رباط (Gym/Jog) — أزرق
    [
        'name'      => 'جينز خصر رباط — بدون ليكار (أزرق)',
        'slug'      => 'men-jeans-jog-waist-blue',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-jog-waist-blue.jpg',
        'sizes'     => ['31','30'],
    ],
    // 7) ممزق خفيف — أسود
    [
        'name'      => 'جينز ممزق خفيف — بدون ليكار (أسود)',
        'slug'      => 'men-jeans-ripped-black',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-ripped-black.jpg',
        'sizes'     => ['36','35','34','33','32','31','30'],
    ],
    // 8) ممزق خفيف — رمادي
    [
        'name'      => 'جينز ممزق خفيف — بدون ليكار (رمادي)',
        'slug'      => 'men-jeans-ripped-grey',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/men-jeans-ripped-grey.jpg',
        'sizes'     => ['36','35','34','33','32','31','30'],
    ],
],


// ===== ملابس رجالي - بنطلونات (كاجوال/كارغو)
'clothing/men/pants' => [
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون زيتي',
        'slug'      => 'men-cargo-ican-olive',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-olive.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون رصاصي غامق',
        'slug'      => 'men-cargo-ican-dark-grey',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-dark-grey.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون أسود',
        'slug'      => 'men-cargo-ican-black',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-black.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'بنطلون شباب كتان لون بتولي Worker',
        'slug'      => 'men-worker-petrol',
        'price'     => 15.99,
        'old_price' => 160,
        'image'     => '/assets/img/demo/men-worker-petrol.jpg',
        'sizes'     => ['42','44','46','48'],
    ],
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون أسود (موديل 2)',
        'slug'      => 'men-cargo-ican-black-v2',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-black-v2.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون كحلي',
        'slug'      => 'men-cargo-ican-navy',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-navy.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون رصاصي فاتح',
        'slug'      => 'men-cargo-ican-light-grey',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-light-grey.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'بنطلون رجالي كاجوال جيب I CAN — لون زيتي (موديل شعار)',
        'slug'      => 'men-cargo-ican-olive-logo',
        'price'     => 32.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/men-cargo-ican-olive-logo.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
],





// ===== ملابس رجالي - رياضة (بنطلونات رياضية)
'clothing/men/sport' => [
    [
        'name'      => 'ICAN TRAINING بنطلون شبابي صيفي سكني غامق',
        'slug'      => 'men-ican-training-dark-grey',
        'price'     => 24.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-ican-training-dark-grey.jpg',
        'sizes'     => ['S','M','L'],
    ],
    [
        'name'      => 'ICAN TRAINING بنطلون شبابي صيفي سكني فاتح',
        'slug'      => 'men-ican-training-light-grey',
        'price'     => 24.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-ican-training-light-grey.jpg',
        'sizes'     => ['S','M','L'],
    ],
    [
        'name'      => 'ICAN TRAINING بنطلون شبابي صيفي كحلي',
        'slug'      => 'men-ican-training-navy',
        'price'     => 24.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-ican-training-navy.jpg',
        'sizes'     => ['S','M','L'],
    ],
    [
        'name'      => 'ICAN TRAINING بنطلون شبابي صيفي أسود',
        'slug'      => 'men-ican-training-black',
        'price'     => 24.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-ican-training-black.jpg',
        'sizes'     => ['S','M','L'],
    ],
    [
        'name'      => 'ICAN WELL BEING TRAINING بنطلون شبابي صيفي',
        'slug'      => 'men-ican-wellbeing-training-black',
        'price'     => 24.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-ican-wellbeing-training-black.jpg',
        'sizes'     => ['S','M','L'],
    ],
    [
        'name'      => "Skechers Men's GOwalk Wear Expedition Jogger Pant (رمادي)",
        'slug'      => 'skechers-men-gowalk-wear-expedition-grey',
        'price'     => 89.99,
        'old_price' => 160,
        'image'     => '/assets/img/demo/skechers-men-gowalk-wear-expedition-grey.jpg',
        'sizes'     => ['S','M','L','XL','2XL'],
    ],
    [
        'name'      => "Skechers Men's GOwalk Wear Expedition Jogger Pant (أسود)",
        'slug'      => 'skechers-men-gowalk-wear-expedition-black',
        'price'     => 89.99,
        'old_price' => 160,
        'image'     => '/assets/img/demo/skechers-men-gowalk-wear-expedition-black.jpg',
        'sizes'     => ['S','M','L','XL','2XL'],
    ],
    [
        'name'      => 'Reebok Men Training French Terry Joggers (كحلي)',
        'slug'      => 'reebok-men-training-french-terry-navy',
        'price'     => 129.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/reebok-men-training-french-terry-navy.jpg',
        'sizes'     => ['S','M','L','XL','2XL'],
    ],
    [
        'name'      => "Skechers Men's Sporty skinny Pant (أسود)",
        'slug'      => 'skechers-men-sporty-skinny-black',
        'price'     => 99.99,
        'old_price' => 190,
        'image'     => '/assets/img/demo/skechers-men-sporty-skinny-black.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
],







'clothing/men/shorts' => [
    [
        'name'      => 'شورت جينز للرجال لون أصفر',
        'slug'      => 'men-shorts-jeans-yellow',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/men-shorts-jeans-yellow.jpg',
        'sizes'     => ['29'],
    ],
    [
        'name'      => 'شورت ستان للرجال لون أسود',
        'slug'      => 'men-shorts-satin-black',
        'price'     => 15.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/men-shorts-satin-black.jpg',
        'sizes'     => ['4XL','3XL','2XL','XL'],
    ],
    [
        'name'      => 'شورت ستان للرجال لون كحلي',
        'slug'      => 'men-shorts-satin-navy',
        'price'     => 15.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/men-shorts-satin-navy.jpg',
        'sizes'     => ['3XL','2XL','XL'],
    ],
    [
        'name'      => "Skechers Mens' Short",
        'slug'      => 'skechers-mens-short',
        'price'     => 99.99,
        'old_price' => 130,
        'image'     => '/assets/img/demo/skechers-mens-short.jpg',
        'sizes'     => ['M'],
    ],
    [
        'name'      => "Under Armour Men's Project Rock Ultimate 5\" Training",
        'slug'      => 'ua-project-rock-ultimate-5-training',
        'price'     => 99.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/ua-project-rock-ultimate-5-training.jpg',
        'sizes'     => ['S','M','L','XL'],
    ],
    [
        'name'      => 'شورت رجالي مع جيب وسحاب',
        'slug'      => 'men-shorts-zip-pocket',
        'price'     => 22.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/men-shorts-zip-pocket.jpg',
        'sizes'     => ['3XL','2XL','XL'],
    ],
    [
        'name'      => 'شورت جينز للرجال لون زهري فاتح',
        'slug'      => 'men-shorts-jeans-light-pink',
        'price'     => 15.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/men-shorts-jeans-light-pink.jpg',
        'sizes'     => ['42','40','38','36'],
    ],
    [
        'name'      => 'شورت جينز للرجال لون كحلي منقط',
        'slug'      => 'men-shorts-jeans-navy-dotted',
        'price'     => 15.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/men-shorts-jeans-navy-dotted1.jpg',
        'sizes'     => ['36'],
    ],
],









'clothing/men/shirts' => [
    [
        'name'      => 'قميص رجالي لون أحمر مع أزرار',
        'slug'      => 'men-shirt-red-buttons',
        'price'     => 15.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/men-shirt-red-buttons.jpg',
        'sizes'     => ['S'],
    ],
    [
        'name'      => 'قميص رجالي لون كحلي وبرني مع سحاب',
        'slug'      => 'men-shirt-navy-zip',
        'price'     => 15.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/men-shirt-navy-zip.jpg',
        'sizes'     => ['M','S'],
    ],
    [
        'name'      => 'قميص رسمي بأكمام طويلة للرجال لون أبيض',
        'slug'      => 'men-formal-shirt-white',
        'price'     => 319.99,
        'old_price' => 350,
        'image'     => '/assets/img/demo/men-formal-shirt-white.jpg',
        'sizes'     => ['L','M'],
    ],
    [
        'name'      => 'قميص رسمي بأكمام طويلة للرجال لون أبيض بخط أحمر',
        'slug'      => 'men-formal-shirt-white-redline',
        'price'     => 319.99,
        'old_price' => 350,
        'image'     => '/assets/img/demo/men-formal-shirt-white-redline.jpg',
        'sizes'     => ['L'],
    ],
    [
        'name'      => 'T-Shirt سلم فت قبة شبابي لون برتقالي',
        'slug'      => 'men-tshirt-orange-slimfit',
        'price'     => 59.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/men-tshirt-orange-slimfit.jpg',
        'sizes'     => ['M','L'],
    ],
    [
        'name'      => 'T-Shirt سلم فت قبة شبابي لون خمري',
        'slug'      => 'men-tshirt-wine-slimfit',
        'price'     => 59.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/men-tshirt-wine-slimfit.jpg',
        'sizes'     => ['2XL'],
    ],
    [
        'name'      => 'قميص كم للرجال لون أزرق غامق',
        'slug'      => 'men-shirt-blue-dark',
        'price'     => 33.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/men-shirt-blue-dark.jpg',
        'sizes'     => ['S'],
    ],
    [
        'name'      => 'قميص رجالي لون أخضر مستقي مع أزرار',
        'slug'      => 'men-shirt-green-buttons',
        'price'     => 15.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/men-shirt-green-buttons.jpg',
        'sizes'     => ['S'],
    ],
],



'clothing/men/tshirts' => [
    [
        'name'      => 'ICAN POLO T-SHIRT بولو تيشيرت شبابي لون زيتي',
        'slug'      => 'ican-polo-tshirt-olive',
        'price'     => 7.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/ican-polo-tshirt-olive.jpg',
        'sizes'     => ['L','M','S'],
    ],
    [
        'name'      => 'ICAN POLO T-SHIRT بولو تيشيرت شبابي لون أبيض',
        'slug'      => 'ican-polo-tshirt-white',
        'price'     => 7.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/ican-polo-tshirt-white.jpg',
        'sizes'     => ['L','M','S'],
    ],
    [
        'name'      => 'Reebok Graphic Series Vector T-Shirt أبيض',
        'slug'      => 'reebok-graphic-series-vector-white',
        'price'     => 69.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/reebok-graphic-series-vector-white.jpg',
        'sizes'     => ['XS','S','M','L'],
    ],
    [
        'name'      => 'تيشيرت شبابي قطن قبة دائرية لون زهري',
        'slug'      => 'round-neck-tee-pink',
        'price'     => 21.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/round-neck-tee-pink.jpg',
        'sizes'     => ['4XL','3XL','2XL','XL','L','M','S'],
    ],
    [
        'name'      => "Reebok Men's Classic Court Sport T-Shirt",
        'slug'      => 'reebok-classic-court-sport-tee',
        'price'     => 139.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/reebok-classic-court-sport-tee.jpg',
        'sizes'     => ['2XL','M','L'],
    ],
    [
        'name'      => "adidas Men's Tiro 25 Competition Training Jersey",
        'slug'      => 'adidas-tiro-25-training-jersey',
        'price'     => 139.99,
        'old_price' => 160,
        'image'     => '/assets/img/demo/adidas-tiro-25-training-jersey.jpg',
        'sizes'     => ['XL','L','S','XS'],
    ],
    [
        'name'      => 'Diadora MENS CTN SPANDEX SHIRT أبيض',
        'slug'      => 'diadora-cotton-spandex-shirt',
        'price'     => 33.00,
        'old_price' => 150,
        'image'     => '/assets/img/demo/diadora-cotton-spandex-shirt.jpg',
        'sizes'     => ['2XL','XL','L','M','S'],
    ],
    [
        'name'      => 'ICAN POLO T-SHIRT بولو تيشيرت شبابي لون رمادي سكني',
        'slug'      => 'ican-polo-tshirt-grey',
        'price'     => 7.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/ican-polo-tshirt-grey.jpg',
        'sizes'     => ['L','M','S'],
    ],
],












'clothing/men/pajamas' => [
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون كحلي مخطط',
        'slug'      => 'pajamas-satin-long-navy-striped',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-navy-striped.jpg',
        'sizes'     => ['54','52','50'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون خمري',
        'slug'      => 'pajamas-satin-long-burgundy',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-burgundy.jpg',
        'sizes'     => ['M','L'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون أسود مخطط',
        'slug'      => 'pajamas-satin-long-black-striped',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-black-striped.jpg',
        'sizes'     => ['52'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون خمري داكن',
        'slug'      => 'pajamas-satin-long-dark-burgundy',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-dark-burgundy.jpg',
        'sizes'     => ['54'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون رمادي مربعات (موديل 1)',
        'slug'      => 'pajamas-satin-long-grey-check-1',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-grey-check-1.jpg',
        'sizes'     => ['54'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون رمادي مربعات (موديل 2)',
        'slug'      => 'pajamas-satin-long-grey-check-2',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-grey-check-2.jpg',
        'sizes'     => ['52'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون كحلي سادة',
        'slug'      => 'pajamas-satin-long-navy',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-navy.jpg',
        'sizes'     => ['54'],
    ],
    [
        'name'      => 'بيجامة ستان بأكمام طويلة (قميص وبنطال) للرجال لون أزرق مخطط',
        'slug'      => 'pajamas-satin-long-blue-striped',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pajamas-satin-long-blue-striped.jpg',
        'sizes'     => ['52','50'],
    ],
],





'clothing/men/jackets' => [
    [
        'name'      => 'سترة رجالية مبطنة ثقيلة لون بيج',
        'slug'      => 'men-jacket-heavy-beige',
        'price'     => 119.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-jacket-heavy-beige.jpg',
        'sizes'     => ['2XL','XL','M'],
    ],
    [
        'name'      => "adidas Mens' Own The Run 3-Stripes Jacket - White",
        'slug'      => 'adidas-own-the-run-3stripes-white',
        'price'     => 339.99,
        'old_price' => 380,
        'image'     => '/assets/img/demo/adidas-own-the-run-3stripes-white.jpg',
        'sizes'     => ['XL','L','M','S'],
    ],
    [
        'name'      => "adidas Mens' Adizero Essentials Running Jacket - Black",
        'slug'      => 'adidas-adizero-essentials-black',
        'price'     => 199.99,
        'old_price' => 320,
        'image'     => '/assets/img/demo/adidas-adizero-essentials-black.jpg',
        'sizes'     => ['L','M'],
    ],
    [
        'name'      => "adidas Essentials 3-Stripes Woven Windbreaker - Black",
        'slug'      => 'adidas-essentials-3stripes-windbreaker-black',
        'price'     => 319.99,
        'old_price' => 350,
        'image'     => '/assets/img/demo/adidas-essentials-3stripes-windbreaker-black.jpg',
        'sizes'     => ['2XL'],
    ],
    [
        'name'      => 'سترة رجالية مبطنة ثقيلة لون أسود',
        'slug'      => 'men-jacket-heavy-black',
        'price'     => 119.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-jacket-heavy-black.jpg',
        'sizes'     => ['L'],
    ],
    [
        'name'      => 'سترة رجالية مبطنة ثقيلة لون سكني',
        'slug'      => 'men-jacket-heavy-grey',
        'price'     => 88.00,
        'old_price' => 120,
        'image'     => '/assets/img/demo/men-jacket-heavy-grey.jpg',
        'sizes'     => ['2XL'],
    ],
    [
        'name'      => 'سترة رجالية مبطنة ثقيلة لون أسود (موديل 2)',
        'slug'      => 'men-jacket-heavy-black-2',
        'price'     => 88.00,
        'old_price' => 120,
        'image'     => '/assets/img/demo/men-jacket-heavy-black-2.jpg',
        'sizes'     => ['3XL'],
    ],
    [
        'name'      => 'سترة رجالية مبطنة ثقيلة لون زيتي',
        'slug'      => 'men-jacket-heavy-olive',
        'price'     => 119.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/men-jacket-heavy-olive.jpg',
        'sizes'     => ['2XL','XL','L'],
    ],
],









'clothing/men/underwear' => [
    [
        'name'      => 'Skechers Mens (41-46) 3 Pairs Socks - Black',
        'slug'      => 'skechers-3pairs-socks-black',
        'price'     => 29.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/skechers-3pairs-socks-black.jpg',
        'sizes'     => ['حجم واحد'],
    ],
    [
        'name'      => 'Skechers Mens (41-46) 3 Pairs Socks - White',
        'slug'      => 'skechers-3pairs-socks-white',
        'price'     => 29.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/skechers-3pairs-socks-white.jpg',
        'sizes'     => ['حجم واحد'],
    ],
    [
        'name'      => 'adidas Unisex Thin and Light Sportswear Ankle Socks 6',
        'slug'      => 'adidas-thin-light-ankle-socks-6',
        'price'     => 89.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/adidas-thin-light-ankle-socks-6.jpg',
        'sizes'     => ['L','M'],
    ],
    [
        'name'      => 'adidas Unisex Cushioned Sportswear Low-Cut Socks 6',
        'slug'      => 'adidas-cushioned-lowcut-socks-6',
        'price'     => 89.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/adidas-cushioned-lowcut-socks-6.jpg',
        'sizes'     => ['L','M'],
    ],
    [
        'name'      => 'شورت داخلي قطن 100% أبيض',
        'slug'      => 'men-cotton-boxer-white',
        'price'     => 12.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/men-cotton-boxer-white.jpg',
        'sizes'     => ['2XL','XL','L','M'],
    ],
    [
        'name'      => 'شباح قطن 100% أبيض',
        'slug'      => 'men-cotton-undershirt-tank-white',
        'price'     => 12.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/men-cotton-undershirt-tank-white.jpg',
        'sizes'     => ['2XL','XL','L'],
    ],
    [
        'name'      => 'فانيلة داخلية قطن 100% أبيض',
        'slug'      => 'men-cotton-inner-tee-white',
        'price'     => 15.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/men-cotton-inner-tee-white.jpg',
        'sizes'     => ['2XL','XL','L','M'],
    ],
    [
        'name'      => 'Skechers Mens (41-46) 3 Pairs Socks - White (Pack)',
        'slug'      => 'skechers-3pairs-socks-white-pack',
        'price'     => 29.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/skechers-3pairs-socks-white-pack.jpg',
        'sizes'     => ['حجم واحد'],
    ],
],








'clothing/women/underwear' => [
    [
        'name'      => 'adidas Unisex Thin and Light Sportswear Ankle Socks 6',
        'slug'      => 'adidas-thin-light-ankle-socks-6-w',
        'price'     => 89.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/adidas-thin-light-ankle-socks-6-w.jpg',
        'sizes'     => ['L','M'],
    ],
    [
        'name'      => 'adidas Unisex Cushioned Sportswear Low-Cut Socks 6',
        'slug'      => 'adidas-cushioned-lowcut-socks-6-w',
        'price'     => 89.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/adidas-cushioned-lowcut-socks-6-w.jpg',
        'sizes'     => ['L','M'],
    ],
    [
        'name'      => 'بدي سوت FULL LICRA نسائي لون رمادي',
        'slug'      => 'women-full-licra-bodysuit-grey',
        'price'     => 3.99,
        'old_price' => 25,
        'image'     => '/assets/img/demo/women-full-licra-bodysuit-grey.jpg',
        'sizes'     => ['2XL'],
    ],
    [
        'name'      => 'طقم داخلي (3 قطع) قطن من milk للنساء بألوان متعددة',
        'slug'      => 'milk-women-3pcs-cotton-set-multi',
        'price'     => 24.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/milk-women-3pcs-cotton-set-multi.jpg',
        'sizes'     => ['2XL','XL','L','S'],
    ],
    [
        'name'      => 'Kalia طقم داخلي هاي سبيد كووول (قطعتين) للنساء — متعدد الألوان',
        'slug'      => 'kalia-women-hi-speed-cool-2pcs',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/kalia-women-hi-speed-cool-2pcs.jpg',
        'sizes'     => ['4XL','3XL','2XL','XL'],
    ],
    [
        'name'      => 'Kalia طقم داخلي بناتي شورت مطبوع (قطعتين) — متعدد الألوان',
        'slug'      => 'kalia-girls-printed-short-2pcs',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/kalia-girls-printed-short-2pcs.jpg',
        'sizes'     => ['3XL','2XL','XL','L'],
    ],
    [
        'name'      => 'Kalia طقم داخلي حردة رقبة خصر عالي (قطعتين) للنساء — ألوان متعددة',
        'slug'      => 'kalia-women-high-waist-top-2pcs',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/kalia-women-high-waist-top-2pcs.jpg',
        'sizes'     => ['4XL','3XL','2XL','XL'],
    ],
    [
        'name'      => 'Kalia طقم داخلي سليب قطن (3 قطع) للنساء — ألوان متعددة',
        'slug'      => 'kalia-women-cotton-briefs-3pcs',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/kalia-women-cotton-briefs-3pcs.jpg',
        'sizes'     => ['3XL','2XL','XL','L'],
    ],
],









'clothing/women/homewear' => [
    [
        'name'      => 'بيجامة ستاتية أحجام كبيرة قماشة الزبدة (لون أحمر منقط)',
        'slug'      => 'plus-butter-pajama-red-dots',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/plus-butter-pajama-red-dots.jpg',
        'sizes'     => ['5XL','4XL','3XL','2XL'],
    ],
    [
        'name'      => 'جمبسوت قصير بناتي للنساء لون أزرق',
        'slug'      => 'women-short-romper-blue',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-short-romper-blue.jpg',
        'sizes'     => ['16','12'],
    ],
    [
        'name'      => 'جمبسوت قصير بناتي لون رمادي',
        'slug'      => 'women-short-romper-grey',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-short-romper-grey.jpg',
        'sizes'     => ['16','14','10','6'],
    ],
    [
        'name'      => 'فستان سهرة قصير — One Size',
        'slug'      => 'women-party-dress-short-one-size',
        'price'     => 69.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-party-dress-short-one-size.jpg',
        'sizes'     => ['حجم واحد'],
    ],
    [
        'name'      => 'بيجامة ستاتية أحجام كبيرة قماشة الزبدة (طقم رمادي)',
        'slug'      => 'plus-butter-pajama-grey',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/plus-butter-pajama-grey.jpg',
        'sizes'     => ['5XL','4XL','3XL','2XL'],
    ],
    [
        'name'      => 'بيجامة ستاتية أحجام كبيرة قماشة الزبدة (طقم أخضر)',
        'slug'      => 'plus-butter-pajama-green',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/plus-butter-pajama-green.jpg',
        'sizes'     => ['5XL','4XL','3XL','2XL'],
    ],
    [
        'name'      => 'بيجامة ستاتية أحجام كبيرة قماشة الزبدة (طقم وردي)',
        'slug'      => 'plus-butter-pajama-pink',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/plus-butter-pajama-pink.jpg',
        'sizes'     => ['5XL','4XL','3XL','2XL'],
    ],
    [
        'name'      => 'بيجامة ستاتية أحجام كبيرة قماشة الزبدة (طقم زيتوني)',
        'slug'      => 'plus-butter-pajama-olive',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/plus-butter-pajama-olive.jpg',
        'sizes'     => ['5XL','4XL','3XL','2XL'],
    ],
],












'clothing/women/pajamas' => [
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة (3 قطع) للنساء لون أخضر',
        'slug'      => 'women-cotton-pajama-3pcs-green',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-3pcs-green.jpg',
        'sizes'     => ['2XL','XL','M'],
    ],
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة للنساء لون زهري',
        'slug'      => 'women-cotton-pajama-pink',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-pink.jpg',
        'sizes'     => ['2XL','XL','M'],
    ],
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة للنساء لون أصفر',
        'slug'      => 'women-cotton-pajama-yellow',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-yellow.jpg',
        'sizes'     => ['2XL','XL','M'],
    ],
    [
        'name'      => 'بيجامة ستاتية لون بنفسجي أشكال — One Size',
        'slug'      => 'women-satin-pajama-purple-onesize',
        'price'     => 19.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/women-satin-pajama-purple-onesize.jpg',
        'sizes'     => ['حجم واحد'],
    ],
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة للنساء لون زهري (موديل 2)',
        'slug'      => 'women-cotton-pajama-pink-2',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-pink-2.jpg',
        'sizes'     => ['2XL','XL','L','M'],
    ],
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة للنساء لون أخضر فاتح',
        'slug'      => 'women-cotton-pajama-light-green',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-light-green.jpg',
        'sizes'     => ['2XL','XL'],
    ],
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة للنساء لون أزرق',
        'slug'      => 'women-cotton-pajama-blue',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-blue.jpg',
        'sizes'     => ['2XL','XL','M'],
    ],
    [
        'name'      => 'بيجامة قطن بأكمام قصيرة (3 قطع) للنساء لون بنفسجي',
        'slug'      => 'women-cotton-pajama-3pcs-purple',
        'price'     => 49.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/women-cotton-pajama-3pcs-purple.jpg',
        'sizes'     => ['2XL','XL'],
    ],
],








'clothing/women/jackets' => [
    [
        'name'      => 'جاكيت رسمي للنساء لون زهري',
        'slug'      => 'women-formal-jacket-pink',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-formal-jacket-pink.jpg',
        'sizes'     => ['42'],
    ],
    [
        'name'      => 'جاكيت صوف للنساء لون بني',
        'slug'      => 'women-wool-jacket-brown',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-jacket-brown.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'جاكيت صوف للنساء لون رمادي',
        'slug'      => 'women-wool-jacket-grey',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-jacket-grey.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'جاكيت صوف للنساء لون أخضر',
        'slug'      => 'women-wool-jacket-green',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-jacket-green.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'جاكيت رسمي للنساء لون بني',
        'slug'      => 'women-formal-jacket-brown',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-formal-jacket-brown.jpg',
        'sizes'     => ['38'],
    ],
    [
        'name'      => 'جاكيت صوف قصير لون أسود',
        'slug'      => 'women-cropped-wool-jacket-black',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-cropped-wool-jacket-black.jpg',
        'sizes'     => ['16','14'],
    ],
    [
        'name'      => 'جاكيت شتوي للنساء لون زيتي (هودي طويل)',
        'slug'      => 'women-long-hooded-coat-olive',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-long-hooded-coat-olive.jpg',
        'sizes'     => ['46'],
    ],
    [
        'name'      => 'جاكيت مخمل للنساء لون برتقالي',
        'slug'      => 'women-velvet-jacket-orange',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-velvet-jacket-orange.jpg',
        'sizes'     => ['38'],
    ],
],








'clothing/women/tops' => [
    [
        'name'      => 'بلوزة صوف للنساء لون أسود (أكمام واسعة)',
        'slug'      => 'women-wool-top-black-wide-sleeve',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-top-black-wide-sleeve.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'بلوزة صوف للنساء لون أسود (ياقة عالية)',
        'slug'      => 'women-wool-top-black-turtleneck',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-top-black-turtleneck.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'بلوزة ربيعية للنساء لون رمادي',
        'slug'      => 'women-spring-top-grey',
        'price'     => 27.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/women-spring-top-grey.jpg',
        'sizes'     => ['M'],
    ],
    [
        'name'      => 'قميص صيفي للنساء لون بيج',
        'slug'      => 'women-summer-shirt-beige',
        'price'     => 65.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/women-summer-shirt-beige.jpg',
        'sizes'     => ['S'],
    ],
    [
        'name'      => 'بلوزة صوف خفيف للنساء لون أسود (كتف مفتوح)',
        'slug'      => 'women-light-wool-top-black-cold-shoulder',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-light-wool-top-black-cold-shoulder.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'بلوزة صوف للنساء لون أسود (ياقة V مع تطريز)',
        'slug'      => 'women-wool-top-black-vneck-emb',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-top-black-vneck-emb.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'بلوزة صوف للنساء لون أسود (ياقة عالية كلاسيك)',
        'slug'      => 'women-wool-top-black-turtleneck-classic',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-top-black-turtleneck-classic.jpg',
        'sizes'     => ['55'],
    ],
    [
        'name'      => 'بلوزة صوف للنساء لون أسود (أكمام واسعة – موديل 2)',
        'slug'      => 'women-wool-top-black-wide-sleeve-2',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/women-wool-top-black-wide-sleeve-2.jpg',
        'sizes'     => ['55'],
    ],
],










'clothing/women/abayas' => [
    [
        'name'      => 'عباية بتصميم تاجر لون أسود',
        'slug'      => 'abaya-trader-design-black',
        'price'     => 259.99,
        'old_price' => 320,
        'image'     => '/assets/img/demo/abaya-trader-design-black.jpg',
        'sizes'     => ['56'],
    ],
    [
        'name'      => 'عباية لون أبيض قطعتين مع شال',
        'slug'      => 'abaya-white-2pcs-with-shawl',
        'price'     => 299.99,
        'old_price' => 370,
        'image'     => '/assets/img/demo/abaya-white-2pcs-with-shawl.jpg',
        'sizes'     => ['54'],
    ],
    [
        'name'      => 'عباية لون أسود أكمام زم',
        'slug'      => 'abaya-black-gathered-sleeves',
        'price'     => 459.99,
        'old_price' => 550,
        'image'     => '/assets/img/demo/abaya-black-gathered-sleeves.jpg',
        'sizes'     => ['52'],
    ],
    [
        'name'      => 'فستان داخلي أبيض',
        'slug'      => 'inner-dress-white',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/inner-dress-white.jpg',
        'sizes'     => ['56'],
    ],
    [
        'name'      => 'عباية فلالي بيج غامق',
        'slug'      => 'abaya-falali-dark-beige',
        'price'     => 259.99,
        'old_price' => 320,
        'image'     => '/assets/img/demo/abaya-falali-dark-beige.jpg',
        'sizes'     => ['56'],
    ],
    [
        'name'      => 'عباية مخمل بيج',
        'slug'      => 'abaya-velvet-beige',
        'price'     => 259.99,
        'old_price' => 320,
        'image'     => '/assets/img/demo/abaya-velvet-beige.jpg',
        'sizes'     => ['58'],
    ],
    [
        'name'      => 'عباية ستان لون بيج',
        'slug'      => 'abaya-satin-beige',
        'price'     => 259.99,
        'old_price' => 320,
        'image'     => '/assets/img/demo/abaya-satin-beige.jpg',
        'sizes'     => ['56'],
    ],
    [
        'name'      => 'عباية دبل كلوش تفصيل لون أسود مع شال',
        'slug'      => 'abaya-double-cloche-black-with-shawl',
        'price'     => 459.99,
        'old_price' => 550,
        'image'     => '/assets/img/demo/abaya-double-cloche-black-with-shawl.jpg',
        'sizes'     => ['56'],
    ],
],








'clothing/women/dresses' => [
    [
        'name'      => 'فستان صيفي للنساء لون أصفر',
        'slug'      => 'summer-dress-yellow',
        'price'     => 65.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/summer-dress-yellow.jpg',
        'sizes'     => ['M'],
    ],
    [
        'name'      => 'فستان صيفي للنساء لون أبيض',
        'slug'      => 'summer-dress-white',
        'price'     => 129.99,
        'old_price' => 180,
        'image'     => '/assets/img/demo/summer-dress-white.jpg',
        'sizes'     => ['XS'],
    ],
    [
        'name'      => 'فستان صيفي للنساء لون كحلي مورد',
        'slug'      => 'summer-dress-navy-floral',
        'price'     => 65.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/summer-dress-navy-floral.jpg',
        'sizes'     => ['XL'],
    ],
    [
        'name'      => 'فستان للمناسبات للنساء لون زهري',
        'slug'      => 'evening-dress-pink',
        'price'     => 129.99,
        'old_price' => 180,
        'image'     => '/assets/img/demo/evening-dress-pink.jpg',
        'sizes'     => ['XL'],
    ],
    [
        'name'      => 'فستان قصير مخمل للنساء لون برتقالي',
        'slug'      => 'short-velvet-dress-orange',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/short-velvet-dress-orange.jpg',
        'sizes'     => ['42'],
    ],
    [
        'name'      => 'عباية صيفية ستان بارد للنساء',
        'slug'      => 'summer-satin-abaya',
        'price'     => 59.99,
        'old_price' => 80,
        'image'     => '/assets/img/demo/summer-satin-abaya.jpg',
        'sizes'     => ['حجم واحد'],
    ],
    [
        'name'      => 'أوفرول للنساء لون أحمر مورد',
        'slug'      => 'jumpsuit-red-floral',
        'price'     => 65.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/jumpsuit-red-floral.jpg',
        'sizes'     => ['M'],
    ],
    [
        'name'      => 'فستان صيفي للنساء لون أسود',
        'slug'      => 'summer-dress-black',
        'price'     => 65.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/summer-dress-black.jpg',
        'sizes'     => ['L'],
    ],
],













'clothing/kids/sets' => [
    [
        'name'      => 'بلوزة بيسك للأطفال لون زيتي',
        'slug'      => 'kids-basic-tee-olive',
        'price'     => 12.99,
        'old_price' => 25,
        'image'     => '/assets/img/demo/kids-basic-tee-olive.jpg',
        'sizes'     => ['8Y','5Y','6Y'],
    ],
    [
        'name'      => 'بلوزة قبة بولو للأطفال والشباب حتى 17 سنة (أزرق سماوي)',
        'slug'      => 'kids-youth-polo-skyblue',
        'price'     => 9.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/kids-youth-polo-skyblue.jpg',
        'sizes'     => ['7Y','8Y','9Y','12Y','13Y','16Y','17Y'],
    ],
    [
        'name'      => 'حرام بيبي لون رمادي',
        'slug'      => 'baby-blanket-grey',
        'price'     => 22.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/baby-blanket-grey.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'جوارب أطفال 5 أزواج (ألوان متعددة)',
        'slug'      => 'kids-socks-5pairs-multi',
        'price'     => 9.99,
        'old_price' => 15,
        'image'     => '/assets/img/demo/kids-socks-5pairs-multi.jpg',
        'sizes'     => ['2-3Y','6-8Y'],
    ],
    [
        'name'      => 'طقم داخلي شباح + شورت للأطفال لون كحلي بنجوم',
        'slug'      => 'kids-set-tank-short-navy-stars',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-set-tank-short-navy-stars.jpg',
        'sizes'     => ['2-3Y'],
    ],
    [
        'name'      => 'طقم داخلي شباح + شورت للأطفال لون رمادي/وردي',
        'slug'      => 'kids-set-tank-short-grey-pink',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-set-tank-short-grey-pink.jpg',
        'sizes'     => ['1-2Y'],
    ],
    [
        'name'      => 'طقم داخلي شباح + شورت للأطفال لون برتقالي بنجوم',
        'slug'      => 'kids-set-tank-short-orange-stars',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-set-tank-short-orange-stars.jpg',
        'sizes'     => ['2-3Y','1-2Y'],
    ],
    [
        'name'      => 'طقم داخلي شباح + شورت للأطفال لون تركواز',
        'slug'      => 'kids-set-tank-short-turquoise',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-set-tank-short-turquoise.jpg',
        'sizes'     => ['2-3Y','1-2Y'],
    ],
],







'clothing/kids/tops' => [
    [
        'name'      => 'بلوزة كت بناتي لون أبيض',
        'slug'      => 'girls-sleeveless-top-white',
        'price'     => 14.99,
        'old_price' => 25,
        'image'     => '/assets/img/demo/girls-sleeveless-top-white.jpg',
        'sizes'     => ['2Y','4Y','6Y','8Y'],
    ],
    [
        'name'      => 'بلوزة كت بناتي لون زهري',
        'slug'      => 'girls-sleeveless-top-pink',
        'price'     => 14.99,
        'old_price' => 25,
        'image'     => '/assets/img/demo/girls-sleeveless-top-pink.jpg',
        'sizes'     => ['2Y','4Y','6Y','8Y'],
    ],
    [
        'name'      => 'بلوزة كت بناتي لون أسود',
        'slug'      => 'girls-sleeveless-top-black',
        'price'     => 14.99,
        'old_price' => 25,
        'image'     => '/assets/img/demo/girls-sleeveless-top-black.jpg',
        'sizes'     => ['2Y','4Y','6Y','8Y'],
    ],
    [
        'name'      => 'بلوزة قبة بولو للأطفال والشباب حتى 17 سنة (أزرق سماوي)',
        'slug'      => 'kids-youth-polo-skyblue',
        'price'     => 9.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/kids-youth-polo-skyblue.jpg',
        'sizes'     => ['7Y','8Y','9Y','10Y','11Y','12Y','13Y','16Y'],
    ],
    [
        'name'      => 'بلوزة بناتي لون أسود (ياقة مزينة)',
        'slug'      => 'girls-top-black-emb-neck',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-top-black-emb-neck.jpg',
        'sizes'     => ['2Y','3Y','4Y','5Y','6Y','8Y','10Y','12Y'],
    ],
    [
        'name'      => 'بلوزة بناتي لون زيتي',
        'slug'      => 'girls-top-olive',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-top-olive.jpg',
        'sizes'     => ['2Y','3Y','4Y','5Y','6Y','8Y','10Y','12Y'],
    ],
    [
        'name'      => 'بلوزة بناتي لون أخضر',
        'slug'      => 'girls-top-green',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-top-green.jpg',
        'sizes'     => ['2Y','3Y','4Y','5Y','6Y','8Y','10Y','12Y'],
    ],
    [
        'name'      => 'بلوزة بناتي لون فوشي',
        'slug'      => 'girls-top-fuchsia',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-top-fuchsia.jpg',
        'sizes'     => ['2Y','3Y','4Y','5Y','6Y','8Y','10Y','12Y'],
    ],
],





'clothing/kids/dresses' => [
    [
        'name'      => 'فستان للأطفال لون زهري',
        'slug'      => 'kids-dress-pink',
        'price'     => 49.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/kids-dress-pink.jpg',
        'sizes'     => ['5Y','3Y'],
    ],
    [
        'name'      => 'فستان للأطفال لون بنفسجي',
        'slug'      => 'kids-dress-purple',
        'price'     => 49.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/kids-dress-purple.jpg',
        'sizes'     => ['5Y','4Y','2Y'],
    ],
    [
        'name'      => 'فستان للأطفال لون أخضر',
        'slug'      => 'kids-dress-green',
        'price'     => 49.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/kids-dress-green.jpg',
        'sizes'     => ['5Y','4Y','3Y','2Y'],
    ],
    [
        'name'      => 'فستان للأطفال لون أبيض',
        'slug'      => 'kids-dress-white',
        'price'     => 49.99,
        'old_price' => 70,
        'image'     => '/assets/img/demo/kids-dress-white.jpg',
        'sizes'     => ['5Y','4Y','3Y','2Y'],
    ],
    [
        'name'      => 'فستان حفلة لون بيج فاتح (بناتي)',
        'slug'      => 'girls-party-dress-beige',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-party-dress-beige.jpg',
        'sizes'     => ['10Y','8Y','6Y'],
    ],
    [
        'name'      => 'فستان نص كم بناتي لون أصفر برسومات نحلة',
        'slug'      => 'girls-half-sleeve-dress-yellow-bee',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-half-sleeve-dress-yellow-bee.jpg',
        'sizes'     => ['6Y'],
    ],
    [
        'name'      => 'فستان نص كم بناتي لون أبيض برسومات زيتوني',
        'slug'      => 'girls-half-sleeve-dress-white-olive-print',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-half-sleeve-dress-white-olive-print.jpg',
        'sizes'     => ['10Y','8Y','6Y'],
    ],
    [
        'name'      => 'فستان نص كم بناتي لون أبيض برسومات قلب أحمر',
        'slug'      => 'girls-half-sleeve-dress-white-red-hearts',
        'price'     => 26.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/girls-half-sleeve-dress-white-red-hearts.jpg',
        'sizes'     => ['10Y'],
    ],
],








'clothing/kids/jackets' => [
    [
        'name'      => 'سترة بناتية مبطنة مع طاقية لون أسود',
        'slug'      => 'girls-padded-hooded-jacket-black',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/girls-padded-hooded-jacket-black.jpg',
        'sizes'     => ['6Y','8Y','10Y','12Y','14Y','16Y'],
    ],
    [
        'name'      => 'سترة بناتية مبطنة مع طاقية لون زهري فاتح',
        'slug'      => 'girls-padded-hooded-jacket-light-pink',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/girls-padded-hooded-jacket-light-pink.jpg',
        'sizes'     => ['6Y','8Y','10Y','12Y','14Y','16Y'],
    ],
    [
        'name'      => 'سترة بناتية مبطنة مع طاقية لون أسود (موديل 2)',
        'slug'      => 'girls-padded-hooded-jacket-black-2',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/girls-padded-hooded-jacket-black-2.jpg',
        'sizes'     => ['6Y','8Y','10Y','12Y','14Y','16Y'],
    ],
    [
        'name'      => 'سترة للأطفال مبطنة مع طاقية لون أسود',
        'slug'      => 'kids-padded-hooded-jacket-black',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/kids-padded-hooded-jacket-black.jpg',
        'sizes'     => ['4Y','6Y','8Y','10Y','12Y','14Y'],
    ],
    [
        'name'      => 'جاكيت فوتر للأطفال لون زهري (بيبي)',
        'slug'      => 'baby-fleece-hoodie-pink',
        'price'     => 15.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/baby-fleece-hoodie-pink.jpg',
        'sizes'     => ['12M','18M','24M'],
    ],
    [
        'name'      => 'جاكيت ولادي لون بني وبيج',
        'slug'      => 'boys-jacket-brown-beige',
        'price'     => 19.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/boys-jacket-brown-beige.jpg',
        'sizes'     => ['12-13Y'],
    ],
    [
        'name'      => 'سترة بناتية مبطنة مع طاقية لون زهري',
        'slug'      => 'girls-padded-hooded-jacket-pink',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/girls-padded-hooded-jacket-pink.jpg',
        'sizes'     => ['6Y','8Y','10Y','12Y','14Y','16Y'],
    ],
    [
        'name'      => 'سترة بناتية مبطنة مع طاقية لون أحمر',
        'slug'      => 'girls-padded-hooded-jacket-red',
        'price'     => 89.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/girls-padded-hooded-jacket-red.jpg',
        'sizes'     => ['6Y','8Y','10Y','12Y','14Y','16Y'],
    ],
],







'clothing/kids/bottoms' => [
    [
        'name'      => 'بنطال جينز للأطفال لون أزرق غامق',
        'slug'      => 'kids-jeans-dark-blue',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/kids-jeans-dark-blue.jpg',
        'sizes'     => ['9Y','11Y','13Y'],
    ],
    [
        'name'      => 'بنطال بناتي مخمل خصر مطاطي لون فوشي',
        'slug'      => 'girls-velvet-pants-fuchsia',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/girls-velvet-pants-fuchsia.jpg',
        'sizes'     => ['5Y','6Y','8Y'],
    ],
    [
        'name'      => 'بنطال بناتي مخمل خصر مطاطي لون بيج',
        'slug'      => 'girls-velvet-pants-beige',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/girls-velvet-pants-beige.jpg',
        'sizes'     => ['3Y','4Y','6Y'],
    ],
    [
        'name'      => 'بنطال للأطفال لون بني',
        'slug'      => 'kids-pants-brown',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/kids-pants-brown.jpg',
        'sizes'     => ['10Y'],
    ],
    [
        'name'      => 'بنطال للأطفال لون أسود',
        'slug'      => 'kids-pants-black',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/kids-pants-black.jpg',
        'sizes'     => ['8Y'],
    ],
    // ضيف/استبدل تحت 'clothing/kids/bottoms'
[
    'name'      => 'بنطال جينز للأطفال لون أزرق غامق',
    'slug'      => 'kids-jeans-dark-blue-9y',
    'price'     => 49.99,
    'old_price' => 100,
    'image'     => '/assets/img/demo/kids-jeans-dark-blue-9y.jpg',
    'sizes'     => ['9Y'],
],
[
    'name'      => 'بنطال جينز للأطفال لون أزرق غامق',
    'slug'      => 'kids-jeans-dark-blue-11y',
    'price'     => 49.99,
    'old_price' => 100,
    'image'     => '/assets/img/demo/kids-jeans-dark-blue-11y.jpg',
    'sizes'     => ['11Y'],
],
[
    'name'      => 'بنطال جينز للأطفال لون أزرق غامق',
    'slug'      => 'kids-jeans-dark-blue-13y',
    'price'     => 49.99,
    'old_price' => 100,
    'image'     => '/assets/img/demo/kids-jeans-dark-blue-13y.jpg',
    'sizes'     => ['13Y'],
],

],






'clothing/kids/underwear' => [
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون بني',
        'slug'      => 'kids-underwear-set-brown',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-brown.jpg',
        'sizes'     => ['2-3Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون أصفر',
        'slug'      => 'kids-underwear-set-yellow',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-yellow.jpg',
        'sizes'     => ['2-3Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون أخضر مشجّر',
        'slug'      => 'kids-underwear-set-green-floral',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-green-floral.jpg',
        'sizes'     => ['2-3Y','1-2Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون زهري مشجّر',
        'slug'      => 'kids-underwear-set-pink-floral',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-pink-floral.jpg',
        'sizes'     => ['1-2Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون رمادي بحافة صفراء',
        'slug'      => 'kids-underwear-set-grey-yellow-trim',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-grey-yellow-trim.jpg',
        'sizes'     => ['2-3Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون أزرق',
        'slug'      => 'kids-underwear-set-blue',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-blue.jpg',
        'sizes'     => ['1-2Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون أحمر',
        'slug'      => 'kids-underwear-set-red',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-red.jpg',
        'sizes'     => ['2-3Y'],
    ],
    [
        'name'      => 'طقم داخلي شبّاح + شورت للأطفال لون تركواز',
        'slug'      => 'kids-underwear-set-turquoise',
        'price'     => 9.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/kids-underwear-set-turquoise.jpg',
        'sizes'     => ['1-2Y'],
    ],
],


'clothing/kids/blankets' => [
    [
        'name'      => 'حرام لِبيبي لون زهري 100×130 سم',
        'slug'      => 'baby-blanket-pink-100x130',
        'price'     => 44.00,
        'old_price' => 60,
        'image'     => '/assets/img/demo/baby-blanket-pink-100x130.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام لِبيبي لون أزرق 100×130 سم',
        'slug'      => 'baby-blanket-blue-100x130',
        'price'     => 44.00,
        'old_price' => 60,
        'image'     => '/assets/img/demo/baby-blanket-blue-100x130.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام لِبيبي لون رمادي 100×130 سم',
        'slug'      => 'baby-blanket-grey-100x130',
        'price'     => 44.00,
        'old_price' => 60,
        'image'     => '/assets/img/demo/baby-blanket-grey-100x130.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام بيبي لون رمادي',
        'slug'      => 'baby-blanket-grey',
        'price'     => 22.00,
        'old_price' => 30,
        'image'     => '/assets/img/demo/baby-blanket-grey-small.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام فُو بيبي حجم 100×75 سم لون أزرق فاتح',
        'slug'      => 'faux-baby-blanket-100x75-light-blue',
        'price'     => 28.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/faux-baby-blanket-100x75-light-blue.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام فُو بيبي حجم 100×75 سم لون رمادي',
        'slug'      => 'faux-baby-blanket-100x75-grey',
        'price'     => 28.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/faux-baby-blanket-100x75-grey.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام فُو بيبي حجم 100×75 سم لون أوف وايت',
        'slug'      => 'faux-baby-blanket-100x75-offwhite',
        'price'     => 28.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/faux-baby-blanket-100x75-offwhite.jpg',
        'sizes'     => ['One Size'],
    ],
    [
        'name'      => 'حرام لِبيبي لون أصفر 100×130 سم',
        'slug'      => 'baby-blanket-yellow-100x130',
        'price'     => 44.00,
        'old_price' => 60,
        'image'     => '/assets/img/demo/baby-blanket-yellow-100x130.jpg',
        'sizes'     => ['One Size'],
    ],
],



'perfumes/men' => [
    [
        'name'      => 'عطر داريج من الرصاصي للرجال - 100 مل',
        'slug'      => 'rasasi-dareej-men-100ml',
        'brand'     => 'Rasasi',
        'price'     => 54.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/rasasi-dareej-men-100.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر سيلفر سينت إنتنس من جاكومو - 100 مل',
        'slug'      => 'silver-scent-intense-100ml',
        'brand'     => 'Jacques Bogart',
        'price'     => 129.99,
        'old_price' => 160,
        'image'     => '/assets/img/demo//silver-scent-intense.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر هوكد بور هوم من رو بروكا للرجال - 100 مل',
        'slug'      => 'hooked-pour-homme-100ml',
        'brand'     => 'Rue Broca',
        'price'     => 79.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/hooked-pour-homme-100.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر نوتيكا فويّاج للرجال - 100 مل',
        'slug'      => 'nautica-voyage-100ml',
        'brand'     => 'Nautica',
        'price'     => 79.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/nautica-voyage-100.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Club De Nuit Intense Man EDP 200ml by Armaf',
        'slug'      => 'club-de-nuit-intense-man-edp-200',
        'brand'     => 'Armaf',
        'price'     => 239.99,
        'old_price' => 270,
        'image'     => '/assets/img/demo/club-de-nuit-intense-man-200.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر أجوود EDP للجنسين - 100 مل',
        'slug'      => 'ajood-edp-100ml',
        'brand'     => 'Lattafa',
        'price'     => 54.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/ajood-100.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر أواان EDP للجنسين - 100 مل',
        'slug'      => 'awaan-edp-100ml',
        'brand'     => 'Lattafa',
        'price'     => 54.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/awaan-100.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر مهرجان EDP للجنسين - 100 مل',
        'slug'      => 'mahrajan-edp-100ml',
        'brand'     => 'Lattafa',
        'price'     => 64.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/mahrajan-100.jpg',
        'sizes'     => [],
    ],
 ],








// ===== معطرات الجو / Air
'perfumes/air' => [
    [
        'name'      => 'معطر جو عِبدان برائحة اللافندر - حجم 25 مل',
        'slug'      => 'room-freshener-abdan-lavender-25ml',
        'brand'     => 'Abdan',
        'price'     => 5.99,
        'old_price' => 9,
        'image'     => '/assets/img/demo/abdan-lavender-25.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جو عِبدان برائحة المحيط اوشنين - حجم 25 مل',
        'slug'      => 'room-freshener-abdan-ocean-25ml',
        'brand'     => 'Abdan',
        'price'     => 5.99,
        'old_price' => 9,
        'image'     => '/assets/img/demo/abdan-ocean-25.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جو عِبدان برائحة الليمون - حجم 25 مل',
        'slug'      => 'room-freshener-abdan-lemon-25ml',
        'brand'     => 'Abdan',
        'price'     => 5.99,
        'old_price' => 9,
        'image'     => '/assets/img/demo/abdan-lemon-25.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جو عِبدان برائحة روز - حجم 25 مل',
        'slug'      => 'room-freshener-abdan-rose-25ml',
        'brand'     => 'Abdan',
        'price'     => 5.99,
        'old_price' => 9,
        'image'     => '/assets/img/demo/abdan-rose-25.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جو عِبدان برائحة الياسمين - حجم 25 مل',
        'slug'      => 'room-freshener-abdan-jasmine-25ml',
        'brand'     => 'Abdan',
        'price'     => 5.99,
        'old_price' => 9,
        'image'     => '/assets/img/demo/abdan-jasmine-25.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جو عِبدان برائحة ليلي - حجم 25 مل',
        'slug'      => 'room-freshener-abdan-lily-25ml',
        'brand'     => 'Abdan',
        'price'     => 5.99,
        'old_price' => 9,
        'image'     => '/assets/img/demo/abdan-lily-25.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جو BLX - كول اكس 250 مل',
        'slug'      => 'blx-cool-x-250ml',
        'brand'     => 'BLX',
        'price'     => 19.99,
        'old_price' => 25,
        'image'     => '/assets/img/demo/blx-coolx-250.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'برنر بروسلاين مع 3 علب زيوت عطرية برائحة الياسمين',
        'slug'      => 'porcelain-burner-3oils-jasmine',
        'brand'     => 'Generic',
        'price'     => 33.00,
        'old_price' => 50,
        'image'     => '/assets/img/demo/porcelain-burner-jasmine-set.jpg',
        'sizes'     => [],
    ],
],








// ===== عطور → بخور
'perfumes/bukhoor'=> [
    [
        'name'      => 'مكعبات مسك جامد ( 6 عدد ) + كيس من عبد الصمد القرشي',
        'slug'      => 'solid-musk-cubes-6-with-bag',
        'price'     => 99.99,
        'old_price' => 140,
        'image'     => '/assets/img/demo/solid-musk-cubes-6-with-bag.jpg',
        'sizes'     => [],
        'brand'     => 'Abdul Samad Al Qurashi',
    ],
    [
        'name'      => 'تبر العود 70 غرام + كيس من عبد الصمد القرشي',
        'slug'      => 'tibr-oud-70g-with-bag',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/tibr-oud-70g-with-bag.jpg',
        'sizes'     => [],
        'brand'     => 'Abdul Samad Al Qurashi',
    ],
    [
        'name'      => 'معمول بخور القرشي الفاخر 90 غرام + كيس من عبد الصمد',
        'slug'      => 'mahmool-bukhoor-90g-with-bag',
        'price'     => 149.99,
        'old_price' => 200,
        'image'     => '/assets/img/demo/mahmool-bukhoor-90g-with-bag.jpg',
        'sizes'     => [],
        'brand'     => 'Abdul Samad Al Qurashi',
    ],
],

// ===== عطور نسائية
'perfumes/women' => [
   [
        'name'      => 'Awaan EDP - للجنسين 100 مل',
        'slug'      => 'awaan-edp-100ml',
        'price'     => 54.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/awaan-edp-women-100.jpg',
        'brand'     => 'Lattafa',
        'sizes'     => [],
    ],
    [
        'name'      => 'Mahrajan EDP - للجنسين 100 مل',
        'slug'      => 'mahrajan-edp-100ml',
        'price'     => 64.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/mahrajan-edp-women-100.jpg',
        'brand'     => 'Lattafa',
        'sizes'     => [],
    ],
    [
        'name'      => 'Nexa Musee EDP By Rue Broca - for Womens 100 ML',
        'slug'      => 'nexa-musee-women-100ml',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/nexa-musee-women-100.jpg',
        'brand'     => 'Rue Broca',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر هوكد بور هوم من رو بروكا للنساء - 100 مل',
        'slug'      => 'hooked-pour-homme-women-100ml',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/hooked-women-100.jpg',
        'brand'     => 'Rue Broca',
        'sizes'     => [],
    ],
    [
        'name'      => 'Versace Crystal Noir للنساء 90 مل',
        'slug'      => 'versace-crystal-noir-90ml',
        'price'     => 219.99,
        'old_price' => 250,
        'image'     => '/assets/img/demo/versace-crystal-noir-90.jpg',
        'brand'     => 'Versace',
        'sizes'     => [],
    ],
    [
        'name'      => 'Lahdath EDP من لطافة للنساء 80 مل',
        'slug'      => 'lahdath-edp-women-80ml',
        'price'     => 64.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/lahdath-women-80.jpg',
        'brand'     => 'Lattafa',
        'sizes'     => [],
    ],
    [
        'name'      => 'Qissa من Paris Corner للنساء 100 مل',
        'slug'      => 'qissa-women-100ml',
        'price'     => 79.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/qissa-women-100.jpg',
        'brand'     => 'Paris Corner',
        'sizes'     => [],
    ],
     [
        'name'      => 'عطر وجود من لطافة وفخامة للنساء - 100 مل',
        'slug'      => 'hooked-pour-homme-women-100ml',
        'price'     => 99.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/hooked-women-1100.jpg',
        'brand'     => 'Rue Broca',
        'sizes'     => [],
    ],
    ],









    // ===== عطور الشعر
'perfumes/hair' => [
    [
        'name'      => 'Redist Hair Perfume Pink Sugar 50ml',
        'slug'      => 'redist-hair-perfume-pink-sugar-50ml',
        'price'     => 74.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/redist-hair-perfume-pink-sugar-50.jpg',
        'brand'     => 'Redist',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر شعر ميراى من ميريام مارفاز للنساء 160مل - Miray Hair Mist',
        'slug'      => 'miray-hair-mist-160ml',
        'price'     => 33.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/miray-hair-mist-160.jpg',
        'brand'     => 'Miray',
        'sizes'     => [],
    ],
    [
        'name'      => 'عطر شعر لالى من ميريام مارفاز للنساء 160مل - Lale Hair Mist',
        'slug'      => 'lale-hair-mist-160ml',
        'price'     => 33.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/lale-hair-mist-160.jpg',
        'brand'     => 'Lale',
        'sizes'     => [],
    ],
    [
        'name'      => 'زيت دباب قوي للشعر 130 مل + كيس من عبد الصمد القرشي',
        'slug'      => 'abdul-samad-qurashi-strong-hair-oil-130ml',
        'price'     => 79.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/asq-strong-hair-oil-130.jpg',
        'brand'     => 'Abdul Samad Al Qurashi',
        'sizes'     => [],
    ],
    [
        'name'      => 'REDIST hair perfume keratin love garden بالكراتين',
        'slug'      => 'redist-hair-perfume-keratin-love-garden',
        'price'     => 74.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/redist-keratin-love-garden-50.jpg',
        'brand'     => 'Redist',
        'sizes'     => [],
    ],
    [
        'name'      => 'REDIST hair perfume argan 50ml',
        'slug'      => 'redist-hair-perfume-argan-50ml',
        'price'     => 74.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/redist-hair-perfume-argan-50.jpg',
        'brand'     => 'Redist',
        'sizes'     => [],
    ],
    ],


    






'perfumes/body' => [
    [
        'name'      => 'لو سيبل بخّاخ مزيل عرق 150 مل',
        'slug'      => 'sebel-deo-spray-150',
        'price'     => 19.99,
        'old_price' => 60,
        'brand'     => 'Le Sebel',
        'image'     => '/assets/img/demo/sebel-deo-spray-150.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'لافلين رول مزيل عرق سبورت يدوم حتى 72 ساعة',
        'slug'      => 'lavilin-sport-72h',
        'price'     => 49.99,
        'old_price' => 80,
        'brand'     => 'Lavilin',
        'image'     => '/assets/img/demo/lavilin-sport-72h.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر جسم good girl – Lovina',
        'slug'      => 'lovina-body-splash-good-girl',
        'price'     => 29.99,
        'old_price' => 40,
        'brand'     => 'Lovina',
        'image'     => '/assets/img/demo/lovina-good-girl.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'بخّاخ معطر للجسم ديليكيت من ميريام مارفاز – 200 مل',
        'slug'      => 'marfaz-delicate-body-200',
        'price'     => 7.99,
        'old_price' => 15,
        'brand'     => 'Miray Marfaz',
        'image'     => '/assets/img/demo/marfaz-delicate-200.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'مزيل عرق رول اون للسيدات – شمبانيا 60 مل (Jori)',
        'slug'      => 'jori-champagne-rollon-60',
        'price'     => 8.99,
        'old_price' => 15,
        'brand'     => 'Jori',
        'image'     => '/assets/img/demo/jori-champagne-rollon-60.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'مزيل عرق رول اون – Core Modern للسيدات 60 مل (Jori)',
        'slug'      => 'jori-core-modern-rollon-60',
        'price'     => 8.99,
        'old_price' => 15,
        'brand'     => 'Jori',
        'image'     => '/assets/img/demo/jori-core-modern-rollon-60.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'معطر هواء حبيبات – ام اس في (ألوان متعددة)',
        'slug'      => 'msv-air-beads-mix',
        'price'     => 19.99,
        'old_price' => 30,
        'brand'     => 'MSV',
        'image'     => '/assets/img/demo/msv-air-beads.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'إسبره موس للتسمير الذاتي – SELF TAN MOUSSE',
        'slug'      => 'self-tan-mousse',
        'price'     => 37.99,
        'old_price' => 70,
        'brand'     => 'Modern',
        'image'     => '/assets/img/demo/self-tan-mousse.jpg',
        'sizes'     => [],
    ],
    ],







// ===== مكياج الشفاه - Lips
'beauty/makeup/lips' => [
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 326 Blood',
        'slug'      => 'pierre-cardin-kissproof-326-blood',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-326-blood.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 336',
        'slug'      => 'pierre-cardin-kissproof-336',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-336.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 356',
        'slug'      => 'pierre-cardin-kissproof-356',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-356.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 353',
        'slug'      => 'pierre-cardin-kissproof-353',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-353.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 360',
        'slug'      => 'pierre-cardin-kissproof-360',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-360.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 350 Coral',
        'slug'      => 'pierre-cardin-kissproof-350-coral',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-350-coral.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 348',
        'slug'      => 'pierre-cardin-kissproof-348',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-348.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    [
        'name'      => 'Pierre Cardin Staylong - Lipcolor Kissproof 347',
        'slug'      => 'pierre-cardin-kissproof-347',
        'price'     => 22.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pierre-cardin-kissproof-347.jpg',
        'brand'     => 'Pierre Cardin',
        'sizes'     => [],
    ],
    ],









// ===== مكياج العيون (Eyes)
'beauty/makeup/eyes' => [
    [
        'name'      => 'pierre cardin paris palette — eyeshadow (1)',
        'slug'      => 'pc-eyeshadow-palette-1',
        'brand'     => 'Pierre Cardin',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pc-eyeshadow-palette-1.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris palette — eyeshadow (2)',
        'slug'      => 'pc-eyeshadow-palette-2',
        'brand'     => 'Pierre Cardin',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pc-eyeshadow-palette-2.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris palette — eyeshadow (3)',
        'slug'      => 'pc-eyeshadow-palette-3',
        'brand'     => 'Pierre Cardin',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pc-eyeshadow-palette-3.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris palette — eyeshadow (4)',
        'slug'      => 'pc-eyeshadow-palette-4',
        'brand'     => 'Pierre Cardin',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pc-eyeshadow-palette-4.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Quiz EYELINER long lasting ultra black 2.5 ml',
        'slug'      => 'quiz-eyeliner-ultra-black-2-5',
        'brand'     => 'Quiz',
        'price'     => 33.00,
        'old_price' => 40,
        'image'     => '/assets/img/demo/quiz-eyeliner-ultra-black-2-5.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'ماسكارا Level Up من بير كاردان',
        'slug'      => 'pc-level-up-mascara',
        'brand'     => 'Pierre Cardin',
        'price'     => 23.99,
        'old_price' => 40,
        'image'     => '/assets/img/demo/pc-level-up-mascara.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Quiz — هواء جيباتس (جليتر عيون) — 4 ألوان',
        'slug'      => 'quiz-eyes-glitter-4colors',
        'brand'     => 'Quiz',
        'price'     => 19.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/quiz-eyes-glitter-4.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris palette — eyeshadow (5)',
        'slug'      => 'pc-eyeshadow-palette-5',
        'brand'     => 'Pierre Cardin',
        'price'     => 49.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/pc-eyeshadow-palette-5.jpg',
        'sizes'     => [],
    ],
    ],







// ===== مكياج: Face
'beauty/makeup/face' => [
    [
        'name'      => 'pierre cardin paris cashmere blush on 357 rosy plum',
        'slug'      => 'pierre-cardin-cashmere-blush-357-rosy-plum',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-cashmere-blush-357-rosy-plum.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'photo filter liquid concealer 13ml shade tan 823',
        'slug'      => 'photo-filter-liquid-concealer-13ml-tan-823',
        'price'     => 29.99,
        'old_price' => 60,
        'image'     => '/assets/img/demo/face-photo-filter-concealer-tan-823.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris cashmere blush on 362 melon',
        'slug'      => 'pierre-cardin-cashmere-blush-362-melon',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-cashmere-blush-362-melon.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris cashmere blush on 358 flamingo pink',
        'slug'      => 'pierre-cardin-cashmere-blush-358-flamingo-pink',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-cashmere-blush-358-flamingo-pink.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Micellar purifying jelly water green tea & bamboo charcoal',
        'slug'      => 'micellar-purifying-jelly-water-green-tea-bamboo-charcoal',
        'price'     => 34.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-micellar-purifying-jelly-water.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris cashmere blush on 361 mocha',
        'slug'      => 'pierre-cardin-cashmere-blush-361-mocha',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-cashmere-blush-361-mocha.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris cashmere blush on 363 peach',
        'slug'      => 'pierre-cardin-cashmere-blush-363-peach',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-cashmere-blush-363-peach.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'pierre cardin paris cashmere blush on 359 spring rose',
        'slug'      => 'pierre-cardin-cashmere-blush-359-spring-rose',
        'price'     => 24.99,
        'old_price' => 50,
        'image'     => '/assets/img/demo/face-cashmere-blush-359-spring-rose.jpg',
        'sizes'     => [],
    ],

    ],










// ===== مكياج - أظافر (Nails)
'beauty/makeup/nails' => [
    [
        'name'      => 'طلاء أظافر (مناكير) من دلفي درجة 80098 حجم 15مل - Delfy',
        'slug'      => 'delfy-nail-polish-80098-15ml',
        'price'     => 13.99,
        'old_price' => 50,
        'brand'     => 'Delfy',
        'image'     => '/assets/img/demo/delfy-80098-15ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'GABRINI PACIFIC NAILPOLISH-89',
        'slug'      => 'gabrini-pacific-nailpolish-89',
        'price'     => 4.99,
        'old_price' => 8,
        'brand'     => 'Gabrini',
        'image'     => '/assets/img/demo/gabrini-pacific-89.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Nail Polish Remover Acetone مزيل طلاء الأظافر - 200 ml (ليمون)',
        'slug'      => 'pierre-cardin-remover-200ml-lemon',
        'price'     => 15.99,
        'old_price' => 30,
        'brand'     => 'Pierre Cardin',
        'image'     => '/assets/img/demo/remover-lemon-200ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Nail Polish Remover Acetone مزيل طلاء الأظافر - 200 ml (نعناع)',
        'slug'      => 'pierre-cardin-remover-200ml-mint',
        'price'     => 15.99,
        'old_price' => 30,
        'brand'     => 'Pierre Cardin',
        'image'     => '/assets/img/demo/remover-mint-200ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'طلاء أظافر (مناكير) من دلفي درجة 1067A حجم 15مل - Delfy',
        'slug'      => 'delfy-nail-polish-1067a-15ml',
        'price'     => 13.99,
        'old_price' => 50,
        'brand'     => 'Delfy',
        'image'     => '/assets/img/demo/delfy-1067a-15ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'طلاء أظافر (مناكير) من دلفي درجة 1071A حجم 15مل - Delfy',
        'slug'      => 'delfy-nail-polish-1071a-15ml',
        'price'     => 13.99,
        'old_price' => 50,
        'brand'     => 'Delfy',
        'image'     => '/assets/img/demo/delfy-1071a-15ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'طلاء أظافر (مناكير) من دلفي درجة 1072A حجم 15مل - Delfy',
        'slug'      => 'delfy-nail-polish-1072a-15ml',
        'price'     => 13.99,
        'old_price' => 50,
        'brand'     => 'Delfy',
        'image'     => '/assets/img/demo/delfy-1072a-15ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'طلاء أظافر (مناكير) من دلفي درجة 7007B حجم 15مل - Delfy',
        'slug'      => 'delfy-nail-polish-7007b-15ml',
        'price'     => 13.99,
        'old_price' => 50,
        'brand'     => 'Delfy',
        'image'     => '/assets/img/demo/delfy-7007b-15ml.jpg',
        'sizes'     => [],
    ],
    ],








// ===== العناية بالبشرة (MART HERB) =====
'beauty/herb/skin' => [
    [
        'name'      => 'Sinoz Pure Cica Serum 30ml',
        'slug'      => 'sinoz-pure-cica-serum-30ml',
        'price'     => 84.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/sinoz-pure-cica-serum-30ml.jpg',
        'brand'     => 'Sinoz',
        'sizes'     => [],
    ],
    [
        'name'      => 'Sinoz Retinol Lift Up Serum 30ml',
        'slug'      => 'sinoz-retinol-liftup-serum-30ml',
        'price'     => 84.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/sinoz-retinol-liftup-serum-30ml.jpg',
        'brand'     => 'Sinoz',
        'sizes'     => [],
    ],
    [
        'name'      => 'Sinoz Sunscreen SPF50+ 50ml',
        'slug'      => 'sinoz-sunscreen-spf50-50ml',
        'price'     => 84.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/sinoz-sunscreen-spf50-50ml.jpg',
        'brand'     => 'Sinoz',
        'sizes'     => [],
    ],
    [
        'name'      => 'Sinoz Pink Touch Color Correcting Cream SPF50 50ml',
        'slug'      => 'sinoz-pink-touch-cc-spf50-50ml',
        'price'     => 84.99,
        'old_price' => 120,
        'image'     => '/assets/img/demo/sinoz-pink-touch-cc-spf50-50ml.jpg',
        'brand'     => 'Sinoz',
        'sizes'     => [],
    ],
    [
        'name'      => 'Sinobaby Diaper Rash Cream with Zinc Oxide 50ml',
        'slug'      => 'sinobaby-diaper-rash-cream-50ml',
        'price'     => 23.99,
        'old_price' => 30,
        'image'     => '/assets/img/demo/sinobaby-diaper-rash-cream-50ml.jpg',
        'brand'     => 'Sinobaby',
        'sizes'     => [],
    ],
    [
        'name'      => 'فرشاة تنظيف الوجه سيليكون شكل قلب',
        'slug'      => 'silicone-heart-face-brush',
        'price'     => 4.99,
        'old_price' => 10,
        'image'     => '/assets/img/demo/silicone-heart-face-brush.jpg',
        'brand'     => 'Generic',
        'sizes'     => [],
    ],
    [
        'name'      => 'Sinoz Beauty Scented Body Oil 250ml',
        'slug'      => 'sinoz-beauty-scented-body-oil-250ml',
        'price'     => 74.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/sinoz-beauty-body-oil-250ml.jpg',
        'brand'     => 'Sinoz',
        'sizes'     => [],
    ],
    [
        'name'      => 'Sinoz Glow Tonic 5% PHA 200ml',
        'slug'      => 'sinoz-glow-tonic-5-pha-200ml',
        'price'     => 64.99,
        'old_price' => 90,
        'image'     => '/assets/img/demo/sinoz-glow-tonic-5-pha-200ml.jpg',
        'brand'     => 'Sinoz',
        'sizes'     => [],
    ],
    ],










// ===== عناية الجسم (MART HERB / Body)
'beauty/herb/body' => [
    [
        'name'      => 'طقم شفرات حلاقة 5 قطع Simply Max للجسم',
        'slug'      => 'simply-max-razors-5pcs',
        'price'     => 7.99,
        'old_price' => 15,
        'image'     => '/assets/img/demo/simply-max-razors-5pcs.jpg',
        'brand'     => 'Simply Max',
        'sizes'     => [],
    ],
    [
        'name'      => 'منظار تنظيف الأذن – طقم أدوات احترافية (Y39)',
        'slug'      => 'ear-cleaning-kit-y39',
        'price'     => 69.99,
        'old_price' => 100,
        'image'     => '/assets/img/demo/ear-cleaning-kit-y39.jpg',
        'brand'     => 'Generic',
        'sizes'     => [],
    ],
    [
        'name'      => 'بكج العناية بالقدم – 4 قطع (ملح، فوار، مقشّر…)',
        'slug'      => 'foot-care-pack-4pcs',
        'price'     => 119.99,
        'old_price' => 150,
        'image'     => '/assets/img/demo/foot-care-pack-4pcs.jpg',
        'brand'     => 'MART HERB',
        'sizes'     => [],
    ],
    [
        'name'      => 'بكج العناية بالشفاه – 2 قطعة (مقشّر + مرطّب)',
        'slug'      => 'lip-care-pack-2pcs',
        'price'     => 49.99,
        'old_price' => 55,
        'image'     => '/assets/img/demo/lip-care-pack-2pcs.jpg',
        'brand'     => 'MART HERB',
        'sizes'     => [],
    ],
    [
        'name'      => 'ليفة استحمام مع صابونة برائحة خشبية للرجال',
        'slug'      => 'woody-men-bath-salt-pouch',
        'price'     => 17.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/woody-men-bath-salt-pouch.jpg',
        'brand'     => 'Balmy',
        'sizes'     => [],
    ],
    [
        'name'      => 'ليفة استحمام مع صابونة برائحة اللافندر',
        'slug'      => 'lavender-bath-salt-pouch',
        'price'     => 17.99,
        'old_price' => 20,
        'image'     => '/assets/img/demo/lavender-bath-salt-pouch.jpg',
        'brand'     => 'Balmy',
        'sizes'     => [],
    ],
    [
        'name'      => 'طقم شفرات سيدات للجسم Max 6 (6 قطع)',
        'slug'      => 'women-body-razors-max6-6pcs',
        'price'     => 7.99,
        'old_price' => 15,
        'image'     => '/assets/img/demo/women-body-razors-max6-6pcs.jpg',
        'brand'     => 'Max',
        'sizes'     => [],
    ],
    [
        'name'      => 'طقم شفرات حلاقة Triple blades (4 قطع) Pacehion',
        'slug'      => 'pacehion-triple-blades-4pcs',
        'price'     => 3.99,
        'old_price' => 10,
        'image'     => '/assets/img/demo/pacehion-triple-blades-4pcs.jpg',
        'brand'     => 'Pacehion',
        'sizes'     => [],
    ],
    ],










// ===== MART HERB — Hair (أصباغ شعر Biomagic)
'beauty/herb/hair' => [
    [
        'name'      => 'Biomagic Hair Color Cream 77.07 Natural Brown Blonde',
        'slug'      => 'biomagic-77-07-natural-brown-blonde',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-77-07.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 6.78 Deep Dark Blonde Beige',
        'slug'      => 'biomagic-6-78-deep-dark-blonde-beige',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-6-78.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 7.72 Beige Blonde',
        'slug'      => 'biomagic-7-72-beige-blonde',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-7-72.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 77.33 Deep Golden Blond',
        'slug'      => 'biomagic-77-33-deep-golden-blond',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-77-33.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 4 Brown',
        'slug'      => 'biomagic-4-brown',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-4-00.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 8.00 Light Blonde',
        'slug'      => 'biomagic-8-00-light-blonde',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-8-00.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 7.00 Blonde',
        'slug'      => 'biomagic-7-00-blonde',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-7-00.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'Biomagic Hair Color Cream 6 Dark Blond',
        'slug'      => 'biomagic-6-00-dark-blond',
        'price'     => 39.99,
        'old_price' => 50,
        'brand'     => 'BioMagic',
        'image'     => '/assets/img/demo/biomagic-6-00.jpg',
        'sizes'     => [],
    ],
    ],

// ========== MART HERB → Oral ==========
'beauty/herb/oral' => [
    [
        'name'      => 'LACALUT INTER DENTAL - BRUSH S (أحمر)',
        'slug'      => 'lacalut-interdental-brush-s',
        'price'     => 20.99,
        'old_price' => 25,
        'brand'     => 'Lacalut',
        'image'     => '/assets/img/demo/lacalut-interdental-brush-s.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'LACALUT INTER DENTAL - BRUSH M (أزرق)',
        'slug'      => 'lacalut-interdental-brush-m',
        'price'     => 20.99,
        'old_price' => 25,
        'brand'     => 'Lacalut',
        'image'     => '/assets/img/demo/lacalut-interdental-brush-m.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'فرشاة أسنان للأطفال 360° درجة',
        'slug'      => 'degree-baby-toothbrush-360',
        'price'     => 6.99,
        'old_price' => 15,
        'brand'     => 'Generic',
        'image'     => '/assets/img/demo/baby-toothbrush-360.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'طقم فرشاة أسنان 12 قطعة',
        'slug'      => 'toothbrush-12-pcs-set',
        'price'     => 8.99,
        'old_price' => 20,
        'brand'     => 'Generic',
        'image'     => '/assets/img/demo/toothbrush-12-pcs-set.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'LACALUT EXTRA SENSITIVE - PASTE (معجون أسنان)',
        'slug'      => 'lacalut-extra-sensitive-paste',
        'price'     => 29.99,
        'old_price' => 35,
        'brand'     => 'Lacalut',
        'image'     => '/assets/img/demo/lacalut-extra-sensitive-paste.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'LACALUT FLORA - MOUTHWASH 300ml',
        'slug'      => 'lacalut-flora-mouthwash-300ml',
        'price'     => 35.99,
        'old_price' => 45,
        'brand'     => 'Lacalut',
        'image'     => '/assets/img/demo/lacalut-flora-mouthwash-300ml.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'LACALUT SENSITIVE Extra Soft - TOOTHBRUSH',
        'slug'      => 'lacalut-sensitive-extra-soft-toothbrush',
        'price'     => 18.99,
        'old_price' => 25,
        'brand'     => 'Lacalut',
        'image'     => '/assets/img/demo/lacalut-sensitive-extra-soft.jpg',
        'sizes'     => [],
    ],
    [
        'name'      => 'LACALUT INTER DENTAL - BRUSH XXS (وردي)',
        'slug'      => 'lacalut-interdental-brush-xxs',
        'price'     => 20.99,
        'old_price' => 25,
        'brand'     => 'Lacalut',
        'image'     => '/assets/img/demo/lacalut-interdental-brush-xxs.jpg',
        'sizes'     => [],
    ],
    ],







    // ===== قسم الجمال > العناية بالأظافر
'beauty/herb/nailcare' => [
    [
        'name'       => 'ماكينة تجفيف مناكير 0807',
        'slug'       => 'nail-dryer-0807',
        'price'      => 19.99,
        'old_price'  => 50,
        'image'      => '/assets/img/demo/nail-dryer-0807.jpg',
        'sku'        => '1033753494',
        'brand'      => null,
        'badges'     => ['flash'], // للبرق
    ],
    [
        'name'       => 'مقص برو ماني رأس عريض (PR-?)',
        'slug'       => 'promani-wide-tip-scissors-pr',
        'price'      => 22.00,
        'old_price'  => 30,
        'image'      => '/assets/img/demo/promani-wide-tip-scissors.jpg',
        'sku'        => '1033755045',
        'brand'      => 'Promani',
        'badges'     => [],
    ],
    [
        'name'       => 'قرَّاطة أظافر برو ماني (PR-102)',
        'slug'       => 'promani-nail-clipper-pr-102',
        'price'      => 25.99,
        'old_price'  => 40,
        'image'      => '/assets/img/demo/promani-nail-clipper-pr-102.jpg',
        'sku'        => '1033755046',
        'brand'      => 'Promani',
        'badges'     => [],
    ],
    [
        'name'       => 'مِبرد أظافر إلكتروني مُفرد',
        'slug'       => 'electric-nail-file-single',
        'price'      => 8.99,
        'old_price'  => 20,
        'image'      => '/assets/img/demo/electric-nail-file.jpg',
        'sku'        => '1033755484',
        'brand'      => null,
        'badges'     => ['flash'], // للبرق
    ],
    [
        'name'       => 'سيباتي الوردي 6 بوصة ميني – مكياج قطعتين',
        'slug'       => 'spatty-pink-6in-mini-2pcs',
        'price'      => 39.99,
        'old_price'  => 50,
        'image'      => '/assets/img/demo/spatty-pink-6in-mini-2pcs.jpg',
        'sku'        => '1033752589',
        'brand'      => 'Spatty',
        'badges'     => [],
        // 'stock'   => 2, // لو بدك تظهر "بقي 2 فقط"
    ],
],
// ===== قسم الجمال > العناية بالأقدام (Foot)
'beauty/herb/foot' => [
    [
        'name'       => 'كريم لمعالجة تشقق وجفاف الكعبين وترطيبهما من كوكو كير',
        'slug'       => 'cococare-heel-crack-repair-cream',
        'price'      => 33.00,
        'old_price'  => 40,
        'image'      => '/assets/img/demo/cococare-heel-crack-repair-cream.jpg',
        'sku'        => '1033752607',
        'brand'      => 'Cococare',
        'badges'     => [], // أضف 'flash' لو بدك أيقونة البرق
    ],
],




        ];

        return $all[$path] ?? [];
    }
}
