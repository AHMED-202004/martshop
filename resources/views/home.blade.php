@extends('layouts.app')
@section('title','الرئيسية - Mart.ps')

{{-- الشريط الذي يظهر تحت الهيدر مباشرة --}}
@section('toolbar')
  <div class="hero-toolbar" id="heroToolbar">
    <a href="/cart" class="header-cart" id="headerCart">
      <span class="badge" id="cartCountTop">0</span>
      <i class="fa-solid fa-cart-shopping"></i>
      <span class="title">المشتريات</span>
    </a>

    <div class="search-bar">
      <input type="text" placeholder="ابحث في مارت..." />
      <button aria-label="بحث"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
  </div>
@endsection

@section('content')
  {{-- الشبكة: سلايدر + تصنيفات --}}
  <main class="container main-grid">
    {{-- السلايدر (يسار) --}}
    <section class="hero">
      <div class="slider" id="slider">
        <div class="slide active">
          <img src="{{ asset('assets/img/slide1.PNG') }}" alt="عرض 1">
          <div class="slide-caption">
            <h2>التشكيلة من ساعات </h2>
            <p>أسعار تبدأ من <span class="price">₪39.99</span></p>
          </div>
        </div>
        <div class="slide">
          <img src="{{ asset('assets/img/slide2.PNG') }}" alt="عرض 2">
          <div class="slide-caption">
            <h2>عروض إلكترونيات مدهشة</h2>
            <p>خصومات حتى <span class="price">50%</span></p>
          </div>
        </div>
        <div class="slide">
          <img src="{{ asset('assets/img/slide3.PNG') }}" alt="عرض 3">
          <div class="slide-caption">
            <h2>أزياء الموسم</h2>
            <p>تسوقي الآن</p>
          </div>
        </div>

        <button class="nav prev" id="prev" aria-label="السابق"><i class="fa-solid fa-angle-right"></i></button>
        <button class="nav next" id="next" aria-label="التالي"><i class="fa-solid fa-angle-left"></i></button>
      </div>
    </section>

    {{-- التصنيفات (يمين) --}}
    <aside class="categories">
      <div class="cat-header">
        <div class="left"><i class="fa-solid fa-location-dot"></i> <span>تصنيفات المنتجات</span></div>
        <div class="right"><i class="fa-solid fa-bars"></i></div>
      </div>

      @php
        $dealsUrl = \Illuminate\Support\Facades\Route::has('deals.index')
                    ? route('deals.index')
                    : url('/deals');
      @endphp

      <ul class="cat-list" id="catList">
        <li class="cat-title">
          <a href="{{ $dealsUrl }}">
            <i class="fa-regular fa-gem"></i> <span>Super Deals</span>
          </a>
        </li>

        <li><a href="/c/men"><i class="fa-solid fa-table-list"></i><span>قسم الرجال</span></a></li>
        <li><a href="/c/women"><i class="fa-solid fa-table-list"></i><span>قسم النساء</span></a></li>

        <li data-cat="shoes"><i class="fa-solid fa-shoe-prints"></i><span>أحذية</span></li>
        <li data-cat="clothing"><i class="fa-solid fa-shirt"></i><span>الملابس</span></li>
        <li data-cat="perfumes"><i class="fa-solid fa-wine-bottle"></i><span>عطور</span></li>
        <li data-cat="beauty"><i class="fa-solid fa-wand-magic-sparkles"></i><span>قسم الجمال</span></li>
        <li data-cat="watches"><i class="fa-regular fa-clock"></i><span>ساعات</span></li>
        <li data-cat="electronics"><i class="fa-solid fa-computer"></i><span>إلكترونيات</span></li>
        <li data-cat="bags"><i class="fa-solid fa-bag-shopping"></i><span>شنط واكسسوارات</span></li>
        <li data-cat="kids"><i class="fa-solid fa-children"></i><span>الأطفال والألعاب</span></li>
        <li data-cat="sporthealth"><i class="fa-solid fa-heart-pulse"></i><span>الرياضة و الصحة</span></li>
        <li data-cat="home"><i class="fa-solid fa-house"></i><span>المنزل والحديقة</span></li>
        <li data-cat="books"><i class="fa-solid fa-book"></i><span>كتب و روايات</span></li>
      </ul>
    </aside>

    {{-- لوح الميجامنيو --}}
    <div id="megaMenu" class="mega">
      <div class="mega-inner" id="megaContent"></div>
    </div>
  </main>


  

{{-- شريط الماركات --}}
<section class="container brands">
  <div class="brands-grid">
    <a class="brand-card" href="{{ route('brands.show', 'rue-broca') }}" title="RUE BROCA">
      <img src="{{ asset('assets/img/brands/307-small_default.jpg') }}" alt="RUE BROCA">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'rock') }}" title="ROCK">
      <img src="{{ asset('assets/img/brands/100-small_default.jpg') }}" alt="ROCK">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'diadora') }}" title="DIADORA">
      <img src="{{ asset('assets/img/brands/3-small_default.jpg') }}" alt="DIADORA">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'somi') }}" title="SOMI">
      <img src="{{ asset('assets/img/brands/287-small_default.jpg') }}" alt="SOMI">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'hi-tec') }}" title="HI-TEC">
      <img src="{{ asset('assets/img/brands/13-small_default.jpg') }}" alt="HI-TEC">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'reebok') }}" title="Reebok">
      <img src="{{ asset('assets/img/brands/85-small_default.jpg') }}" alt="Reebok">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'under-armour') }}" title="Under Armour">
      <img src="{{ asset('assets/img/brands/338-small_default.jpg') }}" alt="Under Armour">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'skechers') }}" title="Skechers">
      <img src="{{ asset('assets/img/brands/9-small_default.jpg') }}" alt="Skechers">
    </a>

    <a class="brand-card" href="{{ route('brands.show', 'adidas') }}" title="Adidas">
      <img src="{{ asset('assets/img/brands/146-small_default (1).jpg') }}" alt="Adidas">
    </a>
  </div>
</section>




  {{-- تنبيه سفلي --}}
  <div class="notice">
    <div class="container">
      أنت تتصفح حاليًا دون تسجيل الدخول. للاستفادة من العروض قم بتسجيل الدخول الآن.
    </div>
  </div>
@endsection
@push('styles')
<style>
  .brands-grid{
    display:grid;
    grid-template-columns:repeat(9,1fr);
    gap:14px;
    margin:18px 0;
  }
  @media (max-width:1400px){ .brands-grid{grid-template-columns:repeat(7,1fr);} }
  @media (max-width:1200px){ .brands-grid{grid-template-columns:repeat(6,1fr);} }
  @media (max-width:992px) { .brands-grid{grid-template-columns:repeat(5,1fr);} }
  @media (max-width:768px) { .brands-grid{grid-template-columns:repeat(3,1fr);} }
  @media (max-width:520px) { .brands-grid{grid-template-columns:repeat(2,1fr);} }

  .brand-card{
    display:flex;align-items:center;justify-content:center;
    background:#fff;border:1px solid var(--border,#eee);border-radius:12px;
    padding:14px;transition:transform .15s ease, box-shadow .15s ease;
  }
  .brand-card:hover{ transform:translateY(-4px); box-shadow:0 8px 20px rgba(0,0,0,.06); }
  .brand-card img{ max-width:100%; max-height:56px; object-fit:contain; display:block; }
</style>


@push('scripts')
<script>
  // لا تعيد تعريف المتغير لو موجود
  window.MEGA = window.MEGA || {};

  // أضف/حدّث عمود "الجمال"
  window.MEGA.beauty = {
    columns: [
      {
        title: 'الجمال',
        links: [
          { text: 'مكياج الشفاه', href: '/c/beauty/makeup/lips' },
          { text: 'مكياج العيون', href: '/c/beauty/makeup/eyes' },
          { text: 'مكياج الوجه',  href: '/c/beauty/makeup/face' },
          { text: 'طلاء الأظافر', href: '/c/beauty/makeup/nails' },
        ],
      },
      {
        title: 'MART HERB',
        links: [
          { text: 'العناية بالبشرة',       href: '/c/beauty/herb/skin' },
          { text: 'العناية بالجسم',        href: '/c/beauty/herb/body' },
          { text: 'العناية بالشعر',        href: '/c/beauty/herb/hair' },
          { text: 'العناية بالفم والأسنان', href: '/c/beauty/herb/oral' },
          { text: 'العناية بالأظافر',      href: '/c/beauty/herb/nailcare' },
          { text: 'العناية بالقدم',        href: '/c/beauty/herb/foot' },
        ],
      },
    ],
  };
  
</script>
@push('scripts')
<script>
  window.MEGA = window.MEGA || {};

  /* ===== الجمال (عندك جاهزة) ===== */
  window.MEGA.beauty = window.MEGA.beauty || {
    columns: [
      {
        title: 'الجمال',
        links: [
          { text: 'مكياج الشفاه', href: '/c/beauty/makeup/lips' },
          { text: 'مكياج العيون', href: '/c/beauty/makeup/eyes' },
          { text: 'مكياج الوجه',  href: '/c/beauty/makeup/face' },
          { text: 'طلاء الأظافر', href: '/c/beauty/makeup/nails' },
        ],
      },
      {
        title: 'MART HERB',
        links: [
          { text: 'العناية بالبشرة',       href: '/c/beauty/herb/skin' },
          { text: 'العناية بالجسم',        href: '/c/beauty/herb/body' },
          { text: 'العناية بالشعر',        href: '/c/beauty/herb/hair' },
          { text: 'العناية بالفم والأسنان', href: '/c/beauty/herb/oral' },
          { text: 'العناية بالأظافر',      href: '/c/beauty/herb/nailcare' },
          { text: 'العناية بالقدم',        href: '/c/beauty/herb/foot' },
        ],
      },
    ],
  };

  /* ===== المنزل والحديقة ===== */
  window.MEGA.home = {
    columns: [
      {
        title: 'اكسسوارات المنزل',
        links: [
          { text: 'اكسسوارات مكتبية',           href: '/c/home/accessories/office' },
          { text: 'أدوات و مستلزمات للمطبخ',     href: '/c/home/accessories/kitchen' },
          { text: 'مستلزمات التنظيف',            href: '/c/home/accessories/cleaning' },
        ],
      },
      {
        title: 'مفروشات',
        links: [
          { text: 'ستائر وبرداي',                 href: '/c/home/furniture/curtains' },
          { text: 'مستلزمات واكسسوارات الحمام',   href: '/c/home/furniture/bath' },
          { text: 'مناشف وبشاكير',               href: '/c/home/furniture/towels' },
          { text: 'كراسي وطاولات',               href: '/c/home/furniture/tables' },
          { text: 'بطانيات و أغطية',              href: '/c/home/furniture/blankets' },
          { text: 'رفوف و ديكورات منزلية',        href: '/c/home/furniture/decor' },
          { text: 'سلال',                         href: '/c/home/furniture/baskets' },
          { text: 'مخدات',                        href: '/c/home/furniture/pillows' },
        ],
      },
      {
        title: 'الإنارة والحديقة',
        links: [
          { text: 'إنارة',               href: '/c/home/garden/lighting' },
          { text: 'منتجات الحديقة',      href: '/c/home/garden/garden' },
          { text: 'مستلزمات الحيوانات',  href: '/c/home/garden/pets' },
          { text: 'كهربائيات المنزل',    href: '/c/home/garden/appliances' },
        ],
      },
    ],
  };

  /* ===== الرياضة و الصحة ===== */
  window.MEGA.sporthealth = {
    columns: [
      {
        title: 'الرياضة',
        links: [
          { text: 'شيكرات ومطارات',            href: '/c/sporthealth/sport/shakers' },
          { text: 'مكملات غذائية وبروتين',      href: '/c/sporthealth/sport/supplements' },
          { text: 'جيم في بيتك',                href: '/c/sporthealth/sport/home-gym' },
          { text: 'منتجات كرة القدم',           href: '/c/sporthealth/sport/football' },
          { text: 'رياضات أخرى',               href: '/c/sporthealth/sport/other' },
        ],
      },
      {
        title: 'الصحة',
        links: [
          { text: 'مشدات وأحزمة طبية',         href: '/c/sporthealth/health/braces' },
          { text: 'أجهزة مساج وتدليك',          href: '/c/sporthealth/health/massage' },
          { text: 'العناية الشخصية',            href: '/c/sporthealth/health/personal' },
          { text: 'مخدات ومساند طبية',         href: '/c/sporthealth/health/pillows' },
          { text: 'ضبانات',                     href: '/c/sporthealth/health/insoles' },
          { text: 'مستلزمات طبية',             href: '/c/sporthealth/health/supplies' },
        ],
      },
    ],
  };

  /* ===== شنط واكسسوارات ===== */
  window.MEGA.bags = {
    columns: [
      {
        title: 'اكسسوارات رجال',
        links: [
          { text: 'محافظ رجالية',   href: '/c/bags/men/wallets-men' },
          { text: 'أحزمة',           href: '/c/bags/men/belts' },
          { text: 'نظارات شمسية',    href: '/c/bags/men/sunglasses' },
        ],
      },
      {
        title: 'شنط وإكسسوارات',
        links: [
          { text: 'شنط كتف',         href: '/c/bags/women/shoulder' },
          { text: 'شنط لابتوب',      href: '/c/bags/women/laptop' },
          { text: 'شنط رياضية',      href: '/c/bags/women/sport' },
          { text: 'محافظ نسائية',    href: '/c/bags/women/wallets-women' },
          { text: 'اكسسوارات للنساء', href: '/c/bags/women/accessories-women' },
        ],
      },
      {
        title: 'مدرسة وقرطاسية',
        links: [
          { text: 'حقائب مدرسية',   href: '/c/bags/school/school' },      // انتبه: /school/school صحيح
          { text: 'قرطاسية',         href: '/c/bags/school/stationery' },
          { text: 'اكسسوارات أخرى',  href: '/c/bags/school/others' },
        ],
      },
    ],
  };
</script>
@endpush

@endpush
<script>
// تأكد إن المتغير موجود
window.MEGA = window.MEGA || {};

/* ===================== عطور ===================== */
window.MEGA.perfumes = {
  columns: [
    {
      title: 'عطور رجالية',
      links: [
        { text: 'عطور رجالية',           href: '/c/perfumes/men' },
        { text: 'معطرات الجو والفراش',    href: '/c/perfumes/air' },
        { text: 'بخور',                   href: '/c/perfumes/bukhoor' },
      ],
    },
    {
      title: 'عطور نسائية',
      links: [
        { text: 'عطور نسائية',            href: '/c/perfumes/women' },
        { text: 'عطور للشعر',             href: '/c/perfumes/hair' },
        { text: 'معطرات الجسم ومزيل العرق', href: '/c/perfumes/body' },
      ],
    },
  ],
};

/* ===================== الرياضة والصحة ===================== */
window.MEGA.sporthealth = {
  columns: [
    {
      title: 'الرياضة',
      links: [
        { text: 'شيكرات ومطارات',        href: '/c/sporthealth/sport/shakers' },
        { text: 'مكملات غذائية وبروتين', href: '/c/sporthealth/sport/supplements' },
        { text: 'جيم في بيتك',           href: '/c/sporthealth/sport/home-gym' },
        { text: 'منتجات كرة القدم',       href: '/c/sporthealth/sport/football' },
        { text: 'رياضات أخرى',           href: '/c/sporthealth/sport/other' },
      ],
    },
    {
      title: 'الصحة',
      links: [
        { text: 'مشدات وأحزمة طبية',     href: '/c/sporthealth/health/braces' },
        { text: 'أجهزة مساج وتدليك',     href: '/c/sporthealth/health/massage' },
        { text: 'العناية الشخصية',       href: '/c/sporthealth/health/personal' },
        { text: 'مخدات ومساند طبية',     href: '/c/sporthealth/health/pillows' },
        { text: 'ضبانات',                href: '/c/sporthealth/health/insoles' },
        { text: 'مستلزمات طبية',         href: '/c/sporthealth/health/supplies' },
      ],
    },
  ],
};

/* ===================== المنزل والحديقة ===================== */
window.MEGA.home = {
  columns: [
    {
      title: 'اكسسوارات المنزل',
      links: [
        { text: 'اكسسوارات مكتبية',         href: '/c/home/accessories/office' },
        { text: 'أدوات و مستلزمات للمطبخ',   href: '/c/home/accessories/kitchen' },
        { text: 'مستلزمات التنظيف',         href: '/c/home/accessories/cleaning' },
      ],
    },
    {
      title: 'مفروشات',
      links: [
        { text: 'ستائر وبرداي',             href: '/c/home/furniture/curtains' },
        { text: 'مستلزمات واكسسوارات الحمام', href: '/c/home/furniture/bath' },
        { text: 'مناشف وبشاكير',            href: '/c/home/furniture/towels' },
        { text: 'كراسي وطاولات',            href: '/c/home/furniture/tables' },
        { text: 'بطانيات و أغطية',          href: '/c/home/furniture/blankets' },  // ← بدل /c/home/blankets
        { text: 'رفوف و ديكورات منزلية',    href: '/c/home/furniture/decor' },
        { text: 'سلال',                      href: '/c/home/furniture/baskets' },
        { text: 'مخدات',                     href: '/c/home/furniture/pillows' },
      ],
    },
    {
      title: 'الإنارة والحديقة',
      links: [
        { text: 'إنارة',               href: '/c/home/garden/lighting' },
        { text: 'منتجات الحديقة',      href: '/c/home/garden/garden' },
        { text: 'مستلزمات الحيوانات',  href: '/c/home/garden/pets' },
        { text: 'كهربائيات المنزل',    href: '/c/home/garden/appliances' },
      ],
    },
  ],
};

/* ===================== شنط واكسسوارات ===================== */
window.MEGA.bags = {
  columns: [
    {
      title: 'اكسسوارات رجال',
      links: [
        { text: 'محافظ رجالية',  href: '/c/bags/men/wallets-men' },
        { text: 'أحزمة',         href: '/c/bags/men/belts' },
        { text: 'نظارات شمسية',  href: '/c/bags/men/sunglasses' },
      ],
    },
    {
      title: 'شنط وإكسسوارات',
      links: [
        { text: 'شنط كتف',        href: '/c/bags/women/shoulder' },
        { text: 'شنط لابتوب',     href: '/c/bags/women/laptop' },
        { text: 'شنط رياضية',     href: '/c/bags/women/sport' },
        { text: 'محافظ نسائية',   href: '/c/bags/women/wallets-women' },
        { text: 'اكسسوارات للنساء', href: '/c/bags/women/accessories-women' },
      ],
    },
    {
      title: 'مدرسة وقرطاسية',
      links: [
        { text: 'حقائب مدرسية', href: '/c/bags/school/school' },
        { text: 'قرطاسية',      href: '/c/bags/school/stationery' },
        { text: 'اكسسوارات أخرى', href: '/c/bags/school/others' },
      ],
    },
  ],
};
</script>

@endpush
