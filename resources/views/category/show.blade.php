@extends('layouts.app')
@section('title', $title.' - التصنيفات')

@section('content')
<div class="container py-4">

  {{-- مسار تنقّل --}}
  <nav class="mb-3 text-sm text-muted">
    @foreach($breadcrumbs as $i => $bc)
      <a href="{{ $bc['href'] }}">{{ $bc['title'] }}</a>
      @if(!$loop->last) <span class="mx-2">›</span> @endif
    @endforeach
  </nav>

  <h1 class="h4 mb-3">{{ $title }}</h1>

  {{-- لو في اختيارات فرعية --}}
  @if(!empty($children))
    <div class="mb-4">
      <div class="d-flex flex-wrap gap-2">
        @foreach($children as $slug => $name)
          <a class="btn btn-outline-secondary btn-sm"
             href="{{ url('/c/'.$path.'/'.$slug) }}">{{ $name }}</a>
        @endforeach
      </div>
    </div>
  @endif

  @php
    // بناء الفلاتر من المنتجات المعروضة
    $brands = []; $colors = []; $sizes = [];

    $inferBrand = function($name){
      $map = [
        'adidas'=>'Adidas','puma'=>'Puma','skechers'=>'Skechers','hush'=>'Hush Puppies',
        'vans'=>'Vans','diadora'=>'Diadora','hi-tec'=>'HI-TEC','reebok'=>'Reebok',
        'golf'=>'GOLF & HORSE','horse'=>'GOLF & HORSE','leather'=>'Leather','جلد'=>'Leather'
      ];
      $low = mb_strtolower($name ?? '');
      foreach($map as $k=>$v){ if(str_contains($low, $k)) return $v; }
      return null;
    };
    $inferColor = function($name){
      $pairs = [
        'أبيض'=>'أبيض','white'=>'White',
        'أسود'=>'أسود','black'=>'Black',
        'رمادي'=>'Grey','grey'=>'Grey','gray'=>'Grey',
        'بني'=>'Brown','brown'=>'Brown',
        'عسلي'=>'Beige','beige'=>'Beige','بيج'=>'Beige',
        'كحلي'=>'Navy','navy'=>'Navy',
        'أزرق'=>'Blue','blue'=>'Blue',
        'أحمر'=>'Red','red'=>'Red',
        'أخضر'=>'Green','green'=>'Green',
        'زيتي'=>'Olive','olive'=>'Olive',
      ];
      $low = mb_strtolower($name ?? '');
      foreach($pairs as $k=>$v){ if(str_contains($low, mb_strtolower($k))) return $v; }
      return null;
    };

    foreach($products as $pp){
      $b = $pp['brand'] ?? $inferBrand($pp['name'] ?? '');
      $c = $pp['color'] ?? $inferColor($pp['name'] ?? '');
      if($b){ $brands[$b] = ($brands[$b] ?? 0) + 1; }
      if($c){ $colors[$c] = ($colors[$c] ?? 0) + 1; }
      foreach(($pp['sizes'] ?? []) as $s){
        $sizes[(string)$s] = ($sizes[(string)$s] ?? 0) + 1;
      }
    }
    ksort($brands); ksort($colors); ksort($sizes, SORT_NATURAL);
  @endphp


@if($products->count())
  <div class="catalog-wrap">

    {{-- الفلاتر يسار (Sticky) --}}
    <aside>
      <div class="filter-card">
        <div class="f-head d-flex align-items-center justify-content-between mb-2">
          <strong>خيارات</strong>
          <button class="btn btn-sm btn-light px-2 py-1" id="clearFilters">مسح الفلاتر</button>
        </div>

        @if(count($brands))
        <div class="f-section">
          <div class="f-title">الماركة</div>
          <div class="f-sep"></div>
          <div class="f-list">
            @foreach($brands as $b => $cnt)
              <label class="f-item">
                <span class="f-count">{{ $cnt }}</span>
                <span class="f-text">{{ $b }}</span>
                <input type="checkbox" class="f-check f-brand" value="{{ $b }}">
              </label>
            @endforeach
          </div>
        </div>
        @endif

        @if(count($colors))
        <div class="f-section">
          <div class="f-title">اللون</div>
          <div class="f-sep"></div>
          <div class="f-list">
            @foreach($colors as $c => $cnt)
              <label class="f-item">
                <span class="f-count">{{ $cnt }}</span>
                <span class="f-text">{{ $c }}</span>
                <input type="checkbox" class="f-check f-color" value="{{ $c }}">
              </label>
            @endforeach
          </div>
        </div>
        @endif

        @if(count($sizes))
        <div class="f-section">
          <div class="f-title">القياس</div>
          <div class="f-sep"></div>
          <div class="f-list f-list--sizes">
            @foreach($sizes as $s => $cnt)
              <label class="f-item f-chip">
                <span class="f-count">{{ $cnt }}</span>
                <span class="f-text">{{ $s }}</span>
                <input type="checkbox" class="f-check f-size" value="{{ $s }}">
              </label>
            @endforeach
          </div>
        </div>
        @endif
      </div>
    </aside>

    {{-- شبكة المنتجات يمين --}}
    <section>
      <div id="gridCount" class="mb-2 small text-muted"></div>
      <div class="product-grid" id="productGrid">
        @foreach($products as $p)
          @php
            $img = Str::startsWith($p['image'] ?? '', ['http','/'])
              ? $p['image']
              : asset($p['image'] ?? 'assets/img/placeholder.png');

            // سمات الفلترة
            $brand = $p['brand'] ?? ($inferBrand($p['name'] ?? '') ?? '');
            $color = $p['color'] ?? ($inferColor($p['name'] ?? '') ?? '');
            $sizesCsv = implode(',', array_map(fn($x)=>(string)$x, $p['sizes'] ?? []));
          @endphp

          <div class="p-card"
               data-product='@json($p)'
               data-brand="{{ $brand }}"
               data-color="{{ $color }}"
               data-sizes="{{ $sizesCsv }}">
            <a href="{{ route('product.show', $p['slug']) ?? '#' }}" class="p-thumb">
              <img src="{{ $img }}" alt="{{ $p['name'] }}">
              @if(!empty($p['old_price']) && $p['old_price'] > $p['price'])
                <span class="p-badge">خصم</span>
              @endif
            </a>

            <div class="p-body">
              <a class="p-title" href="{{ route('product.show', $p['slug']) ?? '#' }}">{{ $p['name'] }}</a>
              <div class="p-price">
                <span class="new">₪{{ number_format($p['price'], 2) }}</span>
                @if(!empty($p['old_price']) && $p['old_price'] > $p['price'])
                  <span class="old">₪{{ number_format($p['old_price'], 0) }}</span>
                @endif
              </div>

              @if(!empty($p['sizes']))
                <div class="p-sizes">
                  @foreach($p['sizes'] as $s)
                    <span class="size">{{ $s }}</span>
                  @endforeach
                </div>
              @endif

              <div class="p-actions">
                <a class="btn-view" href="{{ route('product.show', $p['slug']) ?? '#' }}">عرض المنتج</a>
                <button class="btn-quick js-quick">⚡ عرض سريع</button>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

  </div>
@else
  <div class="alert alert-light">
    لا توجد خيارات إضافية في هذا المستوى.<br>
    لاحقًا سنعرض المنتجات المطابقة لهذا التصنيف هنا.
  </div>
@endif


{{-- مودال العرض السريع --}}
<div id="quickModal" class="q-modal" style="display:none">
  <div class="q-dialog">
    <button class="q-close" aria-label="إغلاق">×</button>
    <div class="q-content">
      <div class="q-left">
        <img id="qImg" src="{{ asset('assets/img/placeholder.png') }}" alt="">
      </div>
      <div class="q-right">
        <h3 id="qTitle" class="mb-2"></h3>
        <div class="q-price mb-3">
          <span id="qNew" class="new"></span>
          <span id="qOld" class="old"></span>
        </div>
        <div id="qSizes" class="q-sizes mb-3"></div>
        <div class="d-flex gap-2">
          <a id="qView" href="#" class="btn btn-primary">عرض المنتج</a>
          <button class="btn btn-outline-dark">إضافة للسلة</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
/* ====== توزيع: فلاتر يسار + منتجات يمين ====== */
.catalog-wrap{
  display:grid; grid-template-columns: 280px 1fr; gap: 24px;
}
@media(max-width: 992px){
  .catalog-wrap{ grid-template-columns: 1fr; }
}

/* ====== صندوق الفلاتر (Sticky) ====== */
.filter-card{
  direction: rtl;
  background:#fff; border:1px solid #eee; border-radius:12px;
  padding:10px 12px;
  position: sticky; top: 80px;
  max-height: calc(100vh - 100px);
  overflow:auto;
  box-shadow:0 2px 10px rgba(0,0,0,.03)
}
.f-head{ background:#ff8a00; color:#fff; border-radius:8px; padding:6px 8px; font-weight:700 }
.f-section{ margin-top:14px }
.f-title{ font-weight:800; margin:4px 0 6px }
.f-sep{ height:1px; background:linear-gradient(to left, transparent 0, transparent 10px, #ddd 10px, #ddd 20px); background-size:20px 1px; margin-bottom:8px }
.f-list{ display:grid; grid-template-columns: 1fr 1fr; gap:6px }
.f-list--sizes{ grid-template-columns: 1fr 1fr }
@media(max-width: 992px){ .f-list{ grid-template-columns: 1fr } }
.f-item{
  display:grid; grid-template-columns: auto 1fr auto;
  align-items:center; gap:6px;
  border:1px solid #eee; border-radius:10px; background:#fafafa;
  padding:6px 8px; font-size:.9rem
}
.f-item.f-chip{ font-size:.85rem }
.f-count{ min-width:26px; text-align:center; background:#f1f3f5; border-radius:6px; padding:2px 6px; color:#666; font-weight:700 }
.f-text{ white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
.f-check{ width:16px; height:16px; margin:0 }

/* ====== شبكة المنتجات ====== */
.product-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:16px }
@media(min-width:1200px){ .product-grid{ grid-template-columns:repeat(4,1fr) } }
@media(max-width:768px){ .product-grid{ grid-template-columns:repeat(2,1fr) } }
@media(max-width:480px){ .product-grid{ grid-template-columns:1fr } }

/* ====== البطاقة + شارة خصم أصغر ====== */
.p-card{ background:#fff; border:1px solid #eee; border-radius:14px; overflow:hidden; display:flex; flex-direction:column }
.p-thumb{ position:relative; display:block; background:#fafafa }
.p-thumb img{ width:100%; height:220px; object-fit:contain }
.p-badge{
  position:absolute; top:6px; left:160px; background:#ffd31d; color:#000;
  border-radius:7px; padding:1px 6px; font-weight:800; font-size:.70rem;
  box-shadow:0 1px 3px rgba(0,0,0,.06)
}
.p-body{padding:12px}
.p-title{display:block;color:#222;font-weight:600;line-height:1.4;margin-bottom:6px}
.p-price{display:flex;align-items:center;gap:10px;margin-bottom:8px}
.p-price .new{color:#0a7b34;font-weight:700}
.p-price .old{text-decoration:line-through;color:#999}
.p-sizes{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
.p-sizes .size{border:1px solid #ddd;padding:2px 8px;border-radius:8px;font-size:12px}

/* ====== الأزرار الجديدة ====== */
.p-actions{display:flex;gap:8px}
.btn-view{
  background:#ef4b4b; color:#fff; border:0; border-radius:10px;
  padding:6px 5px; font-weight:700; font-size:.86rem;
  box-shadow:0 1px 4px rgba(239,75,75,.25)
}
.btn-view:hover{ filter:brightness(0.95) }
.btn-quick{
  background:#fff; color:#333; border:1px solid #ddd; border-radius:10px;
  padding:6px 5px; font-weight:600; font-size:.86rem
}
.btn-quick:hover{ background:#fafafa }

/* ====== المودال ====== */
.q-modal{position:fixed;inset:0;background:rgba(0,0,0,.45);display:none;align-items:center;justify-content:center;z-index:9999}
.q-dialog{width:min(900px,95vw);background:#fff;border-radius:16px;overflow:hidden;position:relative}
.q-close{position:absolute;top:8px;left:10px;border:0;background:transparent;font-size:28px;line-height:1;cursor:pointer}
.q-content{display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:20px}
.q-left img{width:100%;height:360px;object-fit:contain;background:#fafafa;border:1px solid #eee;border-radius:12px}
.q-price .new{color:#0a7b34;font-weight:700;margin-right:8px}
.q-price .old{text-decoration:line-through;color:#999}
.q-sizes{display:flex;flex-wrap:wrap;gap:8px}
.q-sizes .size{border:1px solid #ddd;padding:4px 10px;border-radius:8px}
@media(max-width:768px){.q-content{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
(function(){
  const $  = (s, r=document)=>r.querySelector(s);
  const $$ = (s, r=document)=>Array.from(r.querySelectorAll(s));

  /* ====== عرض سريع ====== */
  const modal = $('#quickModal');
  const img   = $('#qImg');
  const title = $('#qTitle');
  const priceN= $('#qNew');
  const priceO= $('#qOld');
  const sizes = $('#qSizes');
  const view  = $('#qView');

  $$('.js-quick').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const card = btn.closest('.p-card');
      const p = JSON.parse(card.getAttribute('data-product'));

      const imgSrc = p.image && (p.image.startsWith('http') || p.image.startsWith('/'))
        ? p.image : "{{ asset('') }}"+(p.image || 'assets/img/placeholder.png');

      img.src = imgSrc; img.alt = p.name || '';
      title.textContent = p.name || '';
      priceN.textContent = p.price ? ('₪'+(+p.price).toFixed(2)) : '';
      if(p.old_price && +p.old_price > +p.price){
        priceO.textContent = '₪' + Math.round(p.old_price);
        priceO.style.display='inline';
      } else { priceO.style.display='none'; }

      sizes.innerHTML = '';
      (p.sizes||[]).forEach(s=>{
        const chip = document.createElement('span');
        chip.className='size'; chip.textContent=s; sizes.appendChild(chip);
      });

      if(p.slug){
        try{ view.href = "{{ route('product.show','__slug__') }}".replace('__slug__', p.slug); }
        catch(_){ view.href = '#'; }
      } else { view.href = '#'; }

      modal.style.display='flex'; document.body.style.overflow='hidden';
    });
  });
  $('.q-close', modal)?.addEventListener('click', close);
  modal.addEventListener('click', e=>{ if(e.target===modal) close(); });
  function close(){ modal.style.display='none'; document.body.style.overflow=''; }

  /* ====== الفلاتر ====== */
  const productGrid = $('#productGrid');
  const cards = $$('.p-card', productGrid);
  const brandInputs = $$('.f-brand');
  const colorInputs = $$('.f-color');
  const sizeInputs  = $$('.f-size');
  const gridCountEl = $('#gridCount');
  const clearBtn = $('#clearFilters');

  const activeValues = nodes => new Set(nodes.filter(i=>i.checked).map(i=>i.value));

  function applyFilters(){
    const brands = activeValues(brandInputs);
    const colors = activeValues(colorInputs);
    const sizes  = activeValues(sizeInputs);

    let visible = 0;
    cards.forEach(card=>{
      const b = (card.dataset.brand || '').trim();
      const c = (card.dataset.color || '').trim();
      const ss= (card.dataset.sizes || '').split(',').map(s=>s.trim()).filter(Boolean);

      const passBrand = brands.size ? brands.has(b) : true;
      const passColor = colors.size ? colors.has(c) : true;
      const passSize  = sizes.size  ? ss.some(s=>sizes.has(s)) : true;

      const ok = passBrand && passColor && passSize;
      card.style.display = ok ? '' : 'none';
      if(ok) visible++;
    });

  }

  [...brandInputs, ...colorInputs, ...sizeInputs].forEach(inp=>{
    inp.addEventListener('change', applyFilters);
  });

  clearBtn?.addEventListener('click', ()=>{
    [...brandInputs, ...colorInputs, ...sizeInputs].forEach(i=> i.checked=false);
    applyFilters();
  });

  applyFilters();
})();
</script>
@endpush
