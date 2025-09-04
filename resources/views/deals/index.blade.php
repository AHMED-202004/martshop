@extends('layouts.app')
@section('title','Super Deals - Mart.ps')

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
<div class="container" style="padding:8px 0 18px">
  <div style="margin-bottom:10px; color:#777; font-size:14px">
    <a href="{{ url('/') }}">الرئيسية</a> <span>›</span> Super Deals
  </div>

  <div class="deals-layout">
    {{-- الفلاتر --}}
    <aside class="filters-panel">
        <div class="mini-cats">
  <button type="button" id="catsToggle">
    <i class="fa-solid fa-bars"></i>
    <span>التصنيفات</span>
  </button>

  <div class="mini-cats-panel" id="catsPanel">
    <ul>
      <li><a href="{{ route('deals.index') }}"><i class="fa-regular fa-gem"></i> Super Deals</a></li>
      <li><a href="/c/men"><i class="fa-solid fa-table-list"></i> قسم الرجال</a></li>
      <li><a href="/c/women"><i class="fa-solid fa-table-list"></i> قسم النساء</a></li>
      <li><a href="/c/shoes"><i class="fa-solid fa-shoe-prints"></i> أحذية</a></li>
      <li><a href="/c/clothing"><i class="fa-solid fa-shirt"></i> الملابس</a></li>
      <li><a href="/c/perfumes"><i class="fa-solid fa-wine-bottle"></i> عطور</a></li>
      <li><a href="/c/beauty"><i class="fa-solid fa-wand-magic-sparkles"></i> قسم الجمال</a></li>
      <li><a href="/c/watches"><i class="fa-regular fa-clock"></i> ساعات</a></li>
      <li><a href="/c/electronics"><i class="fa-solid fa-computer"></i> إلكترونيات</a></li>
      <li><a href="/c/bags"><i class="fa-solid fa-bag-shopping"></i> شنط واكسسوارات</a></li>
      <li><a href="/c/kids"><i class="fa-solid fa-children"></i> الأطفال والألعاب</a></li>
      <li><a href="/c/sporthealth"><i class="fa-solid fa-heart-pulse"></i> الرياضة و الصحة</a></li>
      <li><a href="/c/home"><i class="fa-solid fa-house"></i> المنزل والحديقة</a></li>
      <li><a href="/c/books"><i class="fa-solid fa-book"></i> كتب و روايات</a></li>
    </ul>
  </div>
</div>

      <form id="filtersForm" method="GET" action="{{ route('deals.index') }}">
        <div class="filters-head">
          <strong>خيارات</strong>
          <label style="display:flex;gap:6px;align-items:center;font-size:13px">
           
          </label>
        </div>

        <div class="filter-box">
          <div class="filter-title">الماركة</div>
          <div class="filter-grid">
            @foreach($brands as $b)
              <label class="filter-item">
                <span>{{ $b->name }}</span>
                <input type="checkbox" name="brand[]" value="{{ $b->id }}" {{ in_array($b->id,$brandIds) ? 'checked' : '' }}>
              </label>
            @endforeach
          </div>
        </div>

        <div class="filter-box">
          <div class="filter-title">اللون</div>
          <div class="filter-grid">
            @foreach($availableColors as $c)
              <label class="filter-item">
                <span>{{ $c }}</span>
                <input type="checkbox" name="color[]" value="{{ $c }}" {{ in_array($c,$colors) ? 'checked' : '' }}>
              </label>
            @endforeach
          </div>
        </div>

        <div class="filter-box">
          <div class="filter-title">الأحجام</div>
          <div class="filter-grid">
            @foreach($alphaList as $s)
              <label class="filter-item">
                <span>{{ $s }}</span>
                <input type="checkbox" name="alpha[]" value="{{ $s }}" {{ in_array($s,$alphaSizes) ? 'checked' : '' }}>
              </label>
            @endforeach
          </div>
        </div>

        <div class="filter-box">
          <div class="filter-title">القياس</div>
          <div class="filter-grid">
            @foreach($numList as $n)
              <label class="filter-item">
                <span>{{ rtrim(rtrim(number_format($n,1,'.',''), '0'),'.') }}</span>
                <input type="checkbox" name="num[]" value="{{ $n }}" {{ in_array((string)$n,$numSizes) ? 'checked' : '' }}>
              </label>
            @endforeach
          </div>
        </div>

        <div class="filter-actions">
          <button type="submit" class="btn btn-primary-outline">تطبيق</button>
          <a href="{{ route('deals.index') }}" class="btn" style="margin-inline-start:6px">إعادة ضبط</a>
        </div>
      </form>
    </aside>

    {{-- النتائج --}}
    <section class="products-area">
      <div class="results-bar">
        <div>عدد النتائج: {{ $products->total() }}</div>
      </div>

      <div class="product-grid">
        @forelse($products as $p)
          @php
  $hasSale = $p->sale_price && $p->sale_price < $p->price;
  $priceNow = $hasSale ? $p->sale_price : $p->price;
  $alpha = $p->variants->where('size_type','alpha')->pluck('size_value')->unique()->values();
  $nums  = $p->variants->where('size_type','num')->pluck('size_value')->unique()->values();
  $img   = $p->image ? asset($p->image) : asset('assets/img/placeholder.png');
@endphp

<article class="product-card">
  <div class="img-wrap">
    <a href="{{ url('/p/'.$p->slug) }}" class="img-link">
      <img src="{{ $img }}" alt="{{ $p->name }}">
    </a>

    @if($hasSale)
      <span class="flash">٪</span>
    @endif

    @php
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

    <button type="button"
            class="qv-btn"
            aria-label="عرض سريع"
            data-qv='@json($qv)'>
      عرض سريع
    </button>
  </div>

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
    <div class="empty">لا توجد نتائج مطابقة للفلاتر الحالية.</div>
  @endforelse
</div>

      <div class="pager">
        {{ $products->links() }}
      </div>
    </section>
  </div>
</div>
@endsection

@push('styles')
<style>
.deals-layout{display:grid; grid-template-columns: 320px 1fr; gap:18px}
@media (max-width: 992px){ .deals-layout{grid-template-columns:1fr} }

.filters-panel{background:#fff; border:1px solid var(--border); border-radius:10px; padding:12px}
.filters-head{display:flex; align-items:center; justify-content:space-between; margin-bottom:10px}
.filter-box{border-top:1px dashed #eee; padding-top:10px; margin-top:10px}
.filter-title{font-weight:800; margin-bottom:8px}
.filter-grid{display:grid; grid-template-columns: repeat(2, 1fr); gap:6px 10px}
.filter-item{display:flex; align-items:center; justify-content:space-between; gap:10px; font-size:14px; padding:6px 8px; border:1px solid #f2f2f2; border-radius:8px; background:#fafafa}
.filter-item input{margin:0}
.filter-actions{margin-top:12px}

.results-bar{display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; color:#666}
.product-grid{display:grid; grid-template-columns: repeat(4, 1fr); gap:16px}
@media (max-width: 1200px){ .product-grid{grid-template-columns: repeat(3, 1fr)} }
@media (max-width: 768px){ .product-grid{grid-template-columns: repeat(2, 1fr)} }

.product-card{background:#fff; border:1px solid var(--border); border-radius:10px; overflow:hidden}
.product-card .img-wrap{display:block; position:relative; background:#fff}
.product-card img{width:100%; aspect-ratio: 1 / 1; object-fit:cover; display:block}
.product-card .flash{position:absolute; inset-block-end:10px; inset-inline-start:10px; background:#ffea00; border-radius:8px; padding:6px 10px; font-weight:800}
.p-body{padding:10px}
.price{display:flex; align-items:baseline; gap:8px; margin-bottom:6px}
.price-old{text-decoration:line-through; color:#999}
.p-name{display:block; color:#333; margin-bottom:8px}
.chips{display:flex; flex-wrap:wrap; gap:6px}
.chip{display:inline-block; border:1px solid var(--border); padding:2px 8px; border-radius:6px; font-size:12px; background:#f9f9f9}
.empty{padding:24px; background:#fff; border:1px dashed #eee; border-radius:8px; text-align:center}
.pager{margin-top:16px}
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('#filtersForm input[type=checkbox]').forEach(el=>{
  el.addEventListener('change', ()=> document.getElementById('filtersForm').submit());
});
</script>
@endpush
