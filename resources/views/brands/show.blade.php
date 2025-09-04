@extends('layouts.app')
@section('title', 'منتجات ماركة ' . $brand->name . ' - Mart.ps')

@section('content')
<div class="container" style="padding:18px 0">

  {{-- مسار بسيط --}}
  <div style="margin-bottom:10px; color:#777; font-size:14px">
    <a href="{{ url('/') }}">الرئيسية</a> <span>›</span>
    <a href="{{ route('brands.show', $brand->slug) }}">الماركات</a> <span>›</span>
    {{ $brand->name }}
  </div>

  <h1 style="font-weight:800; margin:8px 0 14px">منتجات ماركة {{ $brand->name }}</h1>

  <div class="product-grid" style="display:grid;gap:16px;grid-template-columns:repeat(4,1fr)">
    @forelse($products as $p)
      @php
        $hasSale  = $p->sale_price && $p->sale_price < $p->price;
        $priceNow = $hasSale ? $p->sale_price : $p->price;

        $alpha = $p->variants->where('size_type','alpha')->pluck('size_value')->unique()->values();
        $nums  = $p->variants->where('size_type','num')->pluck('size_value')->unique()->values();

        $img = $p->image ? asset($p->image) : asset('assets/img/placeholder.png');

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

      <article class="product-card" style="background:#fff;border:1px solid var(--border,#eee);border-radius:12px;overflow:hidden">
        <div class="img-wrap" style="position:relative;background:#fff">
          <a href="{{ url('/p/'.$p->slug) }}" class="img-link" style="display:block">
            <img src="{{ $img }}" alt="{{ $p->name }}" style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block">
          </a>

          {{-- زر العرض السريع (يقرؤه app.js لديك) --}}
          <button type="button"
                  class="qv-btn"
                  aria-label="عرض سريع"
                  data-qv='@json($qv)'
                  style="position:absolute;left:50%;transform:translateX(-50%);bottom:12px;padding:8px 12px;border-radius:20px;border:1px solid #eee;background:#fff;font-weight:700;box-shadow:0 6px 16px rgba(0,0,0,.08);cursor:pointer;z-index:3;opacity:0;transition:.22s">
            عرض سريع
          </button>
        </div>

        <div class="p-body" style="padding:10px">
          <div class="price" style="display:flex;align-items:baseline;gap:8px;margin-bottom:6px">
            <strong>₪{{ number_format($priceNow,2) }}</strong>
            @if($hasSale)
              <span class="price-old" style="text-decoration:line-through;color:#999">₪{{ number_format($p->price,0) }}</span>
            @endif
          </div>

          <a class="p-name" href="{{ url('/p/'.$p->slug) }}" style="display:block;color:#333;margin-bottom:8px">{{ $p->name }}</a>

          @if($alpha->isNotEmpty())
            <div class="chips" style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:4px">
              @foreach($alpha as $s) <span style="border:1px solid #eee;padding:2px 8px;border-radius:6px;font-size:12px;background:#f9f9f9">{{ $s }}</span> @endforeach
            </div>
          @endif
          @if($nums->isNotEmpty())
            <div class="chips" style="display:flex;flex-wrap:wrap;gap:6px">
              @foreach($nums as $n)
                <span style="border:1px solid #eee;padding:2px 8px;border-radius:6px;font-size:12px;background:#f9f9f9">
                  {{ rtrim(rtrim(number_format($n,1,'.',''), '0'),'.') }}
                </span>
              @endforeach
            </div>
          @endif
        </div>
      </article>
    @empty
      <div style="grid-column:1/-1;padding:24px;background:#fff;border:1px dashed #eee;border-radius:8px;text-align:center">
        لا توجد منتجات لهذه الماركة حاليًا.
      </div>
    @endforelse
  </div>

  <div class="pager" style="margin-top:16px">
    {{ $products->links() }}
  </div>
</div>

{{-- إظهار زر العرض السريع عند الـ hover على الصورة --}}
<style>
  .product-card .img-wrap:hover .qv-btn{opacity:1}
  @media (hover:none){ .product-card .qv-btn{opacity:1} }
</style>
@endsection
