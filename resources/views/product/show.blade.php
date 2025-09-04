{{-- resources/views/product/show.blade.php --}}
@extends('layouts.app')
@section('title', $product->name.' - Mart.ps')

@section('content')
<div class="container" style="padding:16px 0 24px">
  {{-- مسار علوي --}}
  <div class="crumbs" style="margin-bottom:10px; color:#777; font-size:14px">
    <a href="{{ url('/') }}">الرئيسية</a> <span>›</span>
    <a href="{{ url('/c/shoes/men') }}">المنتجات</a> <span>›</span>
    <span>{{ $product->name }}</span>
  </div>

  <div class="pd-wrap">
    {{-- الصورة --}}
    <div class="pd-media">
      @if($hasSale)
        <span class="badge-off" aria-label="خصم">خصم</span>
      @endif
      <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
    </div>

    {{-- التفاصيل --}}
    <div class="pd-info" data-size="">
      <h1 class="pd-title">{{ $product->name }}</h1>

      <div class="pd-meta">
        @if(!empty($product->sku))
          <div>رقم المنتج: <strong>{{ $product->sku }}</strong></div>
        @else
          <div>رقم المنتج: <strong>{{ $product->id }}</strong></div>
        @endif

        @if($product->brand)
          <div>الماركة: <strong>{{ $product->brand->name }}</strong></div>
        @endif
      </div>

      {{-- السعر --}}
      <div class="pd-price">
        <strong class="now">₪{{ number_format($priceNow, 2) }}</strong>
        @if($hasSale)
          <span class="old">₪{{ number_format($product->price, 0) }}</span>
        @endif
      </div>

      {{-- الألوان --}}
      @if($colors->isNotEmpty())
        <div class="pd-block">
          <div class="lbl">اللون</div>
          <div class="clr-swatches" role="list">
            @foreach($colors as $c)
              @php
                $title = is_string($c) ? $c : (string)$c;
                $map = [
                  'black'=>'#000','أسود'=>'#000',
                  'white'=>'#fff','أبيض'=>'#fff',
                  'grey'=>'#9aa0a6','gray'=>'#9aa0a6','رمادي'=>'#9aa0a6',
                  'brown'=>'#7a5230','بني'=>'#7a5230',
                  'navy'=>'#0b2545','كحلي'=>'#0b2545',
                  'blue'=>'#2f6fed','أزرق'=>'#2f6fed',
                  'red'=>'#e53935','أحمر'=>'#e53935',
                  'green'=>'#2e7d32','أخضر'=>'#2e7d32',
                  'beige'=>'#d9c7a3','بيج'=>'#d9c7a3','عسلي'=>'#c49a6c',
                  'olive'=>'#6b7d3a','زيتي'=>'#6b7d3a',
                ];
                $hex = $map[mb_strtolower($title)] ?? '#bbb';
              @endphp
              <span class="swatch" title="{{ $title }}" role="listitem" style="background: {{ $hex }}"></span>
            @endforeach
          </div>
        </div>
      @endif

      {{-- مقاسات حروف --}}
      @if($alphaSizes->isNotEmpty())
        <div class="pd-block">
          <div class="lbl">المقاسات</div>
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
              @php $val = rtrim(rtrim(number_format($n,1,'.',''), '0'),'.'); @endphp
              <button type="button" class="chip size-chip" data-size="{{ $val }}">{{ $val }}</button>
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
    أضف للسلة
  </button>

  <button id="askBtn" class="btn btn-outline" aria-label="اسأل عن المنتج">
    اسأل عن المنتج
  </button>
</div>

      {{-- معلومات إضافية --}}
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
/* تخطيط عام */
.pd-wrap{display:grid;grid-template-columns: 540px 1fr;gap:22px}
@media(max-width:992px){.pd-wrap{grid-template-columns:1fr}}
/* صورة المنتج */
.pd-media{position:relative;background:#fff;border:1px solid var(--border,#eee);border-radius:12px;padding:10px;display:flex;align-items:center;justify-content:center}
.pd-media img{width:100%;height:540px;object-fit:contain;background:#fafafa;border-radius:8px}
.badge-off{position:absolute;top:10px;left:10px;background:#ffd31d;color:#000;border-radius:7px;padding:2px 8px;font-weight:800;font-size:.75rem;box-shadow:0 1px 3px rgba(0,0,0,.08)}
/* معلومات */
.pd-info{background:#fff;border:1px solid var(--border,#eee);border-radius:12px;padding:14px}
.pd-title{font-size:22px;font-weight:800;margin:0 0 6px}
.pd-meta{display:flex;flex-wrap:wrap;gap:16px;color:#666;margin-bottom:8px}
/* السعر */
.pd-price{display:flex;align-items:baseline;gap:10px;margin:8px 0 14px}
.pd-price .now{color:#0a7b34;font-weight:800;font-size:1.25rem}
.pd-price .old{text-decoration:line-through;color:#999}
/* بلوكات */
.pd-block{margin-bottom:12px}
.pd-block .lbl{font-weight:800;margin-bottom:6px}
/* أزرار المقاسات */
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chip{border:1px solid #eee;background:#fafafa;border-radius:10px;padding:6px 12px;font-size:14px;cursor:pointer;transition:.15s}
.chip:hover{border-color:#ff6a00}
.chip.active{border-color:#ff6a00;background:#fff1e9}
/* الألوان */
.clr-swatches{display:flex;gap:8px;align-items:center}
.swatch{width:22px;height:22px;border-radius:6px;border:1px solid #e1e1e1;box-shadow:inset 0 0 0 2px rgba(255,255,255,.45)}
/* أزرار أساسية */
.pd-actions{margin:14px 0;display:flex;gap:10px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;gap:8px;border-radius:10px;padding:10px 14px;cursor:pointer;transition:.12s}
.btn:focus{outline:none;box-shadow:0 0 0 2px rgba(255,106,0,.25)}
.btn.btn-primary{background:#ff6a00;color:#fff;border:0}
.btn.btn-primary:hover{filter:brightness(1.03)}
.btn.btn-outline{background:#fff;color:#333;border:1px solid #ddd}
.btn.btn-outline:hover{border-color:#bbb}
/* معلومات إضافية */
.pd-extra{margin-top:14px;border-top:1px dashed #eee;padding-top:12px}
.pd-extra .row{display:grid;grid-template-columns:160px 1fr;gap:12px;padding:10px 0;border-bottom:1px dashed #f1f1f1}
.pd-extra .th{font-weight:800}
@media(max-width:576px){.pd-extra .row{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
// اختيار المقاس (واجهة فقط)
document.querySelectorAll('.size-chip').forEach(function(btn){
  btn.addEventListener('click', function(){
    document.querySelectorAll('.size-chip').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    btn.closest('.pd-info').dataset.size = btn.dataset.size;
  });
});

// زر أضف للسلة – اربطه بمنطق السلة لديك (localStorage / API)
document.getElementById('addToCartBtn')?.addEventListener('click', function(){
  const price = parseFloat(this.dataset.price || '0');
  // أمثلة تكامل (لو عندك دوال عامة):
  if (window.updateCart) window.updateCart(price);
  if (window.refreshCartCount) window.refreshCartCount();
});
</script>
@endpush






@push('scripts')
<script>
(function(){
  const askBtn = document.getElementById('askBtn');
  if (!askBtn) return;

  const productName = @json($product->name ?? 'منتج');
  const productUrl  = window.location.href;
  const preparedMsg =
`مرحباً 👋
عندي استفسار عن المنتج:
${productName}
الرابط: ${productUrl}`;

  askBtn.addEventListener('click', function(e){
    e.preventDefault();

    // لو عندك الدالة اللي تفتح الدردشة وتعبي النص
    if (window.openSupportChat) {
      window.openSupportChat(preparedMsg);
      return;
    }

    // احتياطي: افتح الودجت يدويًا وعبّي الرسالة
    const widget  = document.getElementById('support-widget');
    const input   = document.getElementById('chatInput');

    if (widget) {
      widget.classList.remove('chat-min');
      widget.classList.add('chat-open');
    }
    if (input) {
      input.value = preparedMsg;
      input.focus();
    }
    document.getElementById('chatBox')?.scrollIntoView({behavior:'smooth', block:'end'});
  });
})();
</script>
@endpush
