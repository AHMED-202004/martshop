@extends('layouts.app')
@section('title','وصلنا حديثًا - Mart.ps')

{{-- لو بدك نفس شريط (سلة + بحث) اللي فوق، فعّله --}}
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
<div class="container" style="padding:18px 0">

  <div style="margin-bottom:10px; color:#777; font-size:14px">
    <a href="{{ url('/') }}">الرئيسية</a> <span>›</span> وصلنا حديثًا
  </div>

  <div class="results-bar" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
    <div>عدد النتائج: {{ $products->total() }}</div>

    <form method="GET" class="sort" style="display:flex;gap:8px">
      <select name="sort" onchange="this.form.submit()">
        <option value="new"        {{ $sort==='new' ? 'selected':'' }}>الأحدث أولاً</option>
        <option value="discount"   {{ $sort==='discount' ? 'selected':'' }}>الأكبر خصمًا</option>
        <option value="price_asc"  {{ $sort==='price_asc' ? 'selected':'' }}>السعر من الأرخص</option>
        <option value="price_desc" {{ $sort==='price_desc' ? 'selected':'' }}>السعر من الأغلى</option>
      </select>
    </form>
  </div>

  <div class="product-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
    @forelse($products as $p)
@php
  $hasSale  = $p->sale_price && $p->sale_price < $p->price;
  $priceNow = $hasSale ? $p->sale_price : $p->price;
  $alpha    = $p->variants->where('size_type','alpha')->pluck('size_value')->unique()->values();
  $nums     = $p->variants->where('size_type','num')->pluck('size_value')->unique()->values();
  $img      = $p->image ? asset($p->image) : asset('assets/img/placeholder.png');

  // بيانات العرض السريع
  $qv = [
    'name'        => $p->name,
    'brand'       => optional($p->brand)->name,
    'img'         => $img,
    'price'       => (float) $p->price,
    'sale'        => (float) $priceNow,
    'hasSale'     => (bool) $hasSale,
    'sizes_alpha' => $alpha,
    'sizes_num'   => $nums,
    'url'         => url('/p/'.$p->slug),
  ];
@endphp

<article class="product-card">
  {{-- بدل a.img-wrap إلى حاوية ثم رابط داخلها؛ هيك الزر ما ينقلك بالخطأ --}}
  <div class="img-wrap" style="position:relative">
    <a href="{{ url('/p/'.$p->slug) }}" class="img-link" style="display:block">
      <img src="{{ $img }}" alt="{{ $p->name }}" style="width:100%;aspect-ratio:1/1;object-fit:cover">
      @if($hasSale)
        <span class="flash">٪</span>
      @endif
    </a>

    {{-- زر العرض السريع - نفس صيغة Super Deals --}}
    <button type="button"
            class="qv-btn"
            aria-label="عرض سريع"
            data-qv='@json($qv)'>
      عرض سريع
    </button>
  </div>

  {{-- باقي محتوى البطاقة (السعر/الاسم/المقاسات) كما هو --}}
  <div class="p-body">
    <div class="price">
      <strong>₪{{ number_format($priceNow,2) }}</strong>
      @if($hasSale)
        <span class="price-old">₪{{ number_format($p->price,0) }}</span>
      @endif
    </div>

    <a class="p-name" href="{{ url('/p/'.$p->slug) }}">{{ $p->name }}</a>

    @if($alpha->isNotEmpty())
      <div class="chips">
        @foreach($alpha as $s) <span class="chip">{{ $s }}</span> @endforeach
      </div>
    @endif

    @if($nums->isNotEmpty())
      <div class="chips">
        @foreach($nums as $n)
          <span class="chip">{{ rtrim(rtrim(number_format($n,1,'.',''), '0'),'.') }}</span>
        @endforeach
      </div>
    @endif
  </div>
</article>

    @empty
      <div class="empty" style="grid-column:1/-1;padding:24px;background:#fff;border:1px dashed #eee;border-radius:8px;text-align:center">
        لا توجد منتجات جديدة حاليًا.
      </div>
    @endforelse
  </div>

  <div class="pager" style="margin-top:16px">
    {{ $products->links() }}
  </div>
</div>
@endsection

@push('styles')
<style>
/* هوفر جميل + إظهار زر العرض السريع */
.product-card:hover{ transform: translateY(-6px) scale(1.02); box-shadow: 0 10px 24px rgba(0,0,0,.08) }
.product-card:hover img{ transform: scale(1.03) }
.product-card .img-wrap:hover .qv-btn{ opacity:1 }

/* إخفاء علامة الخصم الصفراء هنا كمان (حسب طلبك السابق) */
.product-card .flash{ display:none !important; }
</style>
@endpush










@push('styles')
<style>
/* منع الرابط من ابتلاع ضغط الزر */
.product-card .img-wrap{ position:relative; pointer-events:none; }
.product-card .img-wrap img{ pointer-events:auto; }

/* زر العرض السريع بشكل “حبّة” بيضاء */
.product-card .qv-btn{
  position:absolute; left:50%; transform:translateX(-50%);
  bottom:12px;
  padding:8px 14px;
  border-radius:999px;
  border:1px solid var(--border,#e8e8e8);
  background:#fff;
  font-weight:700; cursor:pointer;
  box-shadow:0 6px 16px rgba(0,0,0,.08);
  pointer-events:auto;     /* مهم جداً */
  transition:.2s ease;
}
.product-card .qv-btn:hover{ transform:translateX(-50%) scale(1.03); }
</style>
@endpush
