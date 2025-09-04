@extends('layouts.app')
@section('title','وصلنا حديثًا - Mart.ps')

@section('content')
  <div class="container" style="padding:18px 0">

    {{-- شريط أدوات أعلى الصفحة (سلة + بحث + زر تصنيفات) --}}
    <div class="np-toolbar">
      <a href="/cart" class="header-cart">
        <span class="badge" id="cartCountTop">0</span>
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="title">المشتريات</span>
      </a>

      <div class="search-bar">
        <input type="text" placeholder="ابحث في مارت..." />
        <button aria-label="بحث"><i class="fa-solid fa-magnifying-glass"></i></button>
      </div>

      <button type="button" class="btn cats-btn" id="catsBtn">
        <i class="fa-solid fa-bars"></i> التصنيفات
      </button>
    </div>

    <h1 class="page-title">وصلنا حديثًا</h1>

    {{-- درج التصنيفات (اختياري) --}}
    <div id="catsDrawer" class="cats-drawer">
      <div class="drawer-head">
        <strong>التصنيفات</strong>
        <button class="close" id="catsClose" aria-label="close">&times;</button>
      </div>

      <ul class="cat-list">
        <li class="cat-title">
          <a href="{{ route('deals.index') }}"><i class="fa-regular fa-gem"></i> <span>Super Deals</span></a>
        </li>
        <li><a href="/c/men"><i class="fa-solid fa-table-list"></i><span>قسم الرجال</span></a></li>
        <li><a href="/c/women"><i class="fa-solid fa-table-list"></i><span>قسم النساء</span></a></li>
        <li><a href="/c/shoes"><i class="fa-solid fa-shoe-prints"></i><span>أحذية</span></a></li>
        <li><a href="/c/clothing"><i class="fa-solid fa-shirt"></i><span>الملابس</span></a></li>
        <li><a href="/c/perfumes"><i class="fa-solid fa-wine-bottle"></i><span>عطور</span></a></li>
        <li><a href="/c/beauty"><i class="fa-solid fa-wand-magic-sparkles"></i><span>قسم الجمال</span></a></li>
        <li><a href="/c/watches"><i class="fa-regular fa-clock"></i><span>ساعات</span></a></li>
        <li><a href="/c/electronics"><i class="fa-solid fa-computer"></i><span>إلكترونيات</span></a></li>
        <li><a href="/c/kids"><i class="fa-solid fa-children"></i><span>الأطفال والألعاب</span></a></li>
        <li><a href="/c/sporthealth"><i class="fa-solid fa-heart-pulse"></i><span>الرياضة و الصحة</span></a></li>
        <li><a href="/c/home"><i class="fa-solid fa-house"></i><span>المنزل والحديقة</span></a></li>
        <li><a href="/c/books"><i class="fa-solid fa-book"></i><span>كتب و روايات</span></a></li>
      </ul>
    </div>

    {{-- شبكة المنتجات --}}
    <section class="np-products">
      <div class="product-grid slim">
        @forelse($products as $p)
          @php
            $hasSale  = $p->sale_price && $p->sale_price < $p->price;
            $priceNow = $hasSale ? $p->sale_price : $p->price;

            $alpha = $p->variants->where('size_type','alpha')->pluck('size_value')->unique()->values();
            $nums  = $p->variants->where('size_type','num')->pluck('size_value')->unique()->values();

            $img = $p->image ? asset($p->image) : asset('assets/img/placeholder.png');

            // بيانات العرض السريع (يقرأها app.js)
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
            <div class="img-wrap">
              <a href="{{ url('/p/'.$p->slug) }}" class="img-link">
                <img src="{{ $img }}" alt="{{ $p->name }}">
                {{-- لو بدك علامة الخصم فعّل التالي --}}
                {{-- @if($hasSale) <span class="flash">٪</span> @endif --}}
              </a>

              {{-- زر العرض السريع (خارج الرابط ومع ز-index أعلى) --}}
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

              {{-- المقاسات (اختياري) --}}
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
          <div class="empty">لا توجد منتجات جديدة حاليًا.</div>
        @endforelse
      </div>

      <div class="pager">
        {{ $products->links() }}
      </div>
    </section>
  </div>
@endsection

@push('styles')
<style>
/* شريط الأدوات */
.np-toolbar{display:flex;align-items:center;gap:12px;margin:10px 0 8px}
.np-toolbar .header-cart{display:flex;align-items:center;gap:8px;background:#ff6a00;color:#fff;border-radius:10px;padding:8px 12px}
.np-toolbar .header-cart .badge{background:#16c172;color:#fff;border-radius:999px;padding:2px 8px;font-weight:700}
.np-toolbar .search-bar{display:flex;align-items:center;gap:6px;flex:1}
.np-toolbar .search-bar input{width:100%;height:40px;border:1px solid var(--border,#eee);border-radius:10px;padding:0 12px;background:#fff}
.np-toolbar .search-bar button{height:40px;border:1px solid var(--border,#eee);border-radius:10px;padding:0 12px;background:#fff}
.np-toolbar .cats-btn{height:40px;border:1px solid var(--border,#eee);border-radius:10px;background:#fff;padding:0 12px}

/* عنوان */
.page-title{font-size:28px;font-weight:800;margin:10px 0 16px}

/* درج التصنيفات */
.cats-drawer{position:fixed;inset-inline-end:16px;top:120px;width:320px;max-height:70vh;overflow:auto;background:#fff;border:1px solid #eee;border-radius:12px;padding:10px;box-shadow:0 12px 26px rgba(0,0,0,.08);transform:translateY(-10px);opacity:0;pointer-events:none;transition:.2s}
.cats-drawer.show{transform:none;opacity:1;pointer-events:auto}
.cats-drawer .drawer-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.cats-drawer .drawer-head .close{border:none;background:transparent;font-size:20px;cursor:pointer}
.cats-drawer .cat-list{display:flex;flex-direction:column;gap:6px}
.cats-drawer .cat-list a{display:flex;align-items:center;gap:8px;padding:8px;border:1px solid #f3f3f3;border-radius:10px}
.cats-drawer .cat-list a:hover{background:#fafafa}

/* شبكة المنتجات */
.product-grid.slim{display:grid;gap:16px;grid-template-columns:repeat(5,1fr)}
@media (max-width: 1400px){.product-grid.slim{grid-template-columns:repeat(4,1fr)}}
@media (max-width: 992px){.product-grid.slim{grid-template-columns:repeat(3,1fr)}}
@media (max-width: 768px){.product-grid.slim{grid-template-columns:repeat(2,1fr)}}

/* كرت المنتج */
.product-card{background:#fff;border:1px solid var(--border,#eee);border-radius:12px;overflow:hidden;transition:transform .18s ease, box-shadow .18s ease}
.product-card:hover{transform:translateY(-6px) scale(1.02);box-shadow:0 10px 24px rgba(0,0,0,.08)}
.product-card .img-wrap{position:relative;background:#fff}
.product-card .img-link{display:block}
.product-card img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block;transition:transform .25s}
.product-card:hover img{transform:scale(1.03)}
.p-body{padding:10px}
.price{display:flex;align-items:baseline;gap:8px;margin-bottom:6px}
.price-old{text-decoration:line-through;color:#999}
.chips{display:flex;flex-wrap:wrap;gap:6px}
.chip{display:inline-block;border:1px solid var(--border,#eee);padding:2px 8px;border-radius:6px;font-size:12px;background:#f9f9f9}

/* زر العرض السريع (فوق الرابط) */
.product-card .qv-btn{
  position:absolute; left:50%; transform:translateX(-50%);
  bottom:12px; padding:8px 12px; border-radius:20px;
  border:1px solid var(--border,#eee); background:#fff; cursor:pointer;
  font-weight:700; box-shadow:0 6px 16px rgba(0,0,0,.08);
  opacity:0; transition:.22s; z-index:3;
}
.product-card .img-wrap:hover .qv-btn{opacity:1}
@media (hover:none){ .product-card .qv-btn{opacity:1} }

/* إخفاء شارة % هنا (لو بدك) */
.product-card .flash{display:none !important}

/* فراغ لا توجد نتائج */
.empty{grid-column:1/-1;padding:24px;background:#fff;border:1px dashed #eee;border-radius:8px;text-align:center}
.pager{margin-top:16px}
</style>
@endpush

@push('scripts')
<script>
(function(){
  // تحديث شارة السلة (من localStorage إن كنت تستخدمه كاحتياطي)
  try{
    var c = parseInt(localStorage.getItem('cart_count')||'0',10);
    var el = document.getElementById('cartCountTop');
    if(el) el.textContent = c;
  }catch(e){}

  // فتح/إغلاق درج التصنيفات
  const btn = document.getElementById('catsBtn');
  const drawer = document.getElementById('catsDrawer');
  const closeBtn = document.getElementById('catsClose');

  function closeDrawer(){ drawer?.classList.remove('show'); }
  btn?.addEventListener('click', ()=> drawer.classList.toggle('show'));
  closeBtn?.addEventListener('click', closeDrawer);
  document.addEventListener('click', (e)=>{
    if(!drawer?.classList.contains('show')) return;
    const inside = e.target.closest('#catsDrawer') || e.target.closest('#catsBtn');
    if(!inside) closeDrawer();
  });
  document.addEventListener('keydown', (e)=>{ if(e.key==='Escape') closeDrawer(); });
})();
</script>
@endpush
