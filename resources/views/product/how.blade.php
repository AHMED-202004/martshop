@extends('layouts.app')
@section('title', $product->name.' - Mart.ps')

@section('content')
<div class="container" style="padding:16px 0 24px">
  {{-- مسار علوي --}}
  <div style="margin-bottom:10px; color:#777; font-size:14px">
    <a href="{{ url('/') }}">الرئيسية</a> <span>›</span>
    <a href="javascript:void(0)">المنتجات</a> <span>›</span>
    <span>{{ $product->name }}</span>
  </div>

  <div class="pd-wrap">
    {{-- الصورة --}}
    <div class="pd-media">
      <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
    </div>

    {{-- التفاصيل --}}
    <div class="pd-info">
      <h1 class="pd-title">{{ $product->name }}</h1>

      <div class="pd-meta">
        <div>رقم المنتج: <strong>{{ $product->id }}</strong></div>
        @if($product->brand)
          <div>الماركة: <strong>{{ $product->brand->name }}</strong></div>
        @endif
      </div>

      <div class="pd-price">
        <strong>₪{{ number_format($priceNow, 2) }}</strong>
        @if($hasSale)
          <span class="old">₪{{ number_format($product->price, 0) }}</span>
        @endif
      </div>

      {{-- الألوان (اختياري) --}}
      @if($colors->isNotEmpty())
        <div class="pd-block">
          <div class="lbl">اللون</div>
          <div class="chips">
            @foreach($colors as $c)
              <span class="chip" data-color="{{ $c }}">{{ $c }}</span>
            @endforeach
          </div>
        </div>
      @endif

      {{-- مقاسات حروف --}}
      @if($alphaSizes->isNotEmpty())
        <div class="pd-block">
          <div class="lbl">المقاسات (حروف)</div>
          <div class="chips">
            @foreach($alphaSizes as $s)
              <button type="button" class="chip size-chip" data-size="{{ $s }}">{{ $s }}</button>
            @endforeach
          </div>
        </div>
      @endif

      {{-- مقاسات أرقام --}}
      @if($numSizes->isNotEmpty())
        <div class="pd-block">
          <div class="lbl">المقاسات (أرقام)</div>
          <div class="chips">
            @foreach($numSizes as $n)
              <button type="button" class="chip size-chip" data-size="{{ rtrim(rtrim(number_format($n,1,'.',''), '0'),'.') }}">
                {{ rtrim(rtrim(number_format($n,1,'.',''), '0'),'.') }}
              </button>
            @endforeach
          </div>
        </div>
      @endif

      {{-- أزرار --}}
      <div class="pd-actions">
        <button id="addToCartBtn"
                class="btn btn-primary"
                data-add-to-cart
                data-price="{{ $priceNow }}"
                aria-label="أضف للسلة">
          <i class="fa-solid fa-cart-plus"></i>
          أضف للسلة
        </button>
      </div>

      {{-- معلومات إضافية (نص ثابت شبيه بالصورة) --}}
      <div class="pd-extra">
        <div class="row">
          <div class="th">طرق الدفع</div>
          <div class="td">الدفع عند الاستلام.</div>
        </div>

        <div class="row">
          <div class="th">رسوم التوصيل</div>
          <div class="td">
            داخل غزة: مجاني للطلبات من 250 شيكل وأكثر، وإلا 20 شيكل.<br>
            الضفة: خلال 3–7 أيام. مناطق 48: خلال 4–8 أيام.
          </div>
        </div>

        <div class="row">
          <div class="th">مدة التوصيل</div>
          <div class="td">3–7 أيام عمل.</div>
        </div>

        <div class="row">
          <div class="th">سياسة التبديل/الإرجاع</div>
          <div class="td">
            يمكن التبديل خلال 24 ساعة من الاستلام (بحال توفر القياسات)، ويُفضَّل فحص المنتج لحظة الاستلام.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
.pd-wrap{display:grid;grid-template-columns: 520px 1fr;gap:22px}
@media(max-width:992px){.pd-wrap{grid-template-columns:1fr}}

.pd-media{background:#fff;border:1px solid var(--border,#eee);border-radius:10px;padding:8px;display:flex;align-items:center;justify-content:center}
.pd-media img{width:100%;max-width:480px;aspect-ratio:1/1;object-fit:cover;border-radius:8px}

.pd-info{background:#fff;border:1px solid var(--border,#eee);border-radius:10px;padding:14px}
.pd-title{font-size:22px;font-weight:800;margin:0 0 6px}
.pd-meta{display:flex;gap:16px;color:#666;margin-bottom:8px}
.pd-price{display:flex;align-items:baseline;gap:10px;margin:8px 0 14px}
.pd-price .old{text-decoration:line-through;color:#999}

.pd-block{margin-bottom:12px}
.pd-block .lbl{font-weight:800;margin-bottom:6px}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chip{border:1px solid #eee;background:#fafafa;border-radius:8px;padding:6px 10px;font-size:14px;cursor:pointer}
.chip.active{border-color:#ff6a00;background:#fff1e9}

.pd-actions{margin:14px 0}
.btn{display:inline-flex;align-items:center;gap:8px;background:#ff6a00;color:#fff;border:0;border-radius:10px;padding:10px 14px;cursor:pointer}
.btn:hover{filter:brightness(1.02)}

.pd-extra{margin-top:14px;border-top:1px dashed #eee;padding-top:12px}
.pd-extra .row{display:grid;grid-template-columns:160px 1fr;gap:12px;padding:10px 0;border-bottom:1px dashed #f1f1f1}
.pd-extra .th{font-weight:800}
</style>
@endpush

@push('scripts')
<script>
// اختيار المقاس بصريًا (اختياري)
document.querySelectorAll('.size-chip').forEach(function(btn){
  btn.addEventListener('click', function(){
    document.querySelectorAll('.size-chip').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    // ممكن تخزين المقاس المختار إذا حاب ترسله للسيرفر لاحقًا
    btn.closest('.pd-info').dataset.size = btn.dataset.size;
  });
});

// زر أضف للسلة – يعتمد سكربت السلة الموجود عندك (localStorage + تحديث العداد)
document.getElementById('addToCartBtn')?.addEventListener('click', function(){
  const price = parseFloat(this.dataset.price || '0');

  // لو عندك وظيفة updateCart من app.js:
  if (window.updateCart) window.updateCart(price);

  // ولو عندك refreshCartCount (من السيرفر)، نادِها:
  if (window.refreshCartCount) window.refreshCartCount();
});
</script>
@endpush
