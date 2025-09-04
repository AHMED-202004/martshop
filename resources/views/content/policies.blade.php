








@extends('layouts.app')

@section('title', 'سياسات الشركة - Mart.ps')

@section('content')
<div class="container policies-page">



{{-- شريط المشتريات + البحث (مثل الرئيسية) --}}
@php
  $cartUrl = \Illuminate\Support\Facades\Route::has('cart.index')
              ? route('cart.index') : url('/cart');   // نتجنب خطأ cart.index
@endphp

<div class="hp-topwrap">
  <div class="container">
    <div class="hp-row">
     


 <form action="{{ url('/search') }}" method="GET" class="hp-search" role="search">
      <input
        type="search"
        name="q"
        placeholder="ابحثْ في مارت..."
        aria-label="ابحثْ في مارت"
      />
      <button type="submit" aria-label="بحث">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5A6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19zM4 9.5C4 6.46 6.46 4 9.5 4S15 6.46 15 9.5S12.54 15 9.5 15S4 12.54 4 9.5"/>
        </svg>
      </button>
  
      </form>
    </div>
  </div>
</div>
@push('styles')
<style>
  .hp-topwrap{ margin-top:10px; }
  .hp-row{
    display:flex; align-items:center; gap:12px;
    margin:8px 0 12px;
  }
  .hp-cart{
    display:flex; align-items:center; justify-content:center; gap:10px;
    min-width:150px; height:40px;
    background:#f37021; color:#fff; border-radius:8px;
    font-weight:800; letter-spacing:.3px;
    box-shadow:0 10px 22px rgba(220, 215, 214, 0.18);
    text-decoration:none;
  }
  .hp-cart__badge{
    display:inline-flex; align-items:center; justify-content:center;
    min-width:22px; height:22px; padding:0 6px;
    background:#19c46b; color:#fff; border-radius:999px;
    font-size:12px; font-weight:800; line-height:1;
    
  }
  .hp-search{ flex:5; position:relative; height:48px; }
  .hp-search input{
    width:93%; height:93%;
    background:#fff; border:1px solid #eee; border-radius:8px;
    padding:0 52px 0 16px; direction:rtl;
    font-size:15px; color:#222;
    box-shadow: inset 0 0 0 1px rgba(0,0,0,.02), 0 8px 20px rgba(0,0,0,.04);
    outline:none;
  }
  .hp-search button{
    position:absolute; left:17px; top:50%; transform:translateY(-50%);
    width:42px; height:42px; border-radius:8px;
    border:0; background:#eee; color:(0, 0, 0, 0.18); cursor:pointer;
  }
  @media (max-width:680px){
    .hp-row{flex-direction:column; gap:10px;}
    .hp-cart,.hp-search{width:100%;}
  }
</style>
@endpush















  {{-- أعلى الصفحة: عنوان + تبويبات سريعة --}}
  <div class="policies-header">
    <h1>سياسات شركة مارت للتسويق الإلكتروني</h1>
    <div class="quick-tabs">
      <a href="#shipping">طرق التوصيل</a>
      <a href="#exchange">سياسة التبديل</a>
      <a href="#returns">سياسة الإرجاع</a>
      <a href="#payment">طرق الدفع</a>
      <a href="#privacy">سياسة الخصوصية</a>
    </div>
  </div>

  {{-- طرق التوصيل --}}
  <section id="shipping" class="card policy-card">
    <div class="card-title">طرق التوصيل</div>
    <ul class="note-list">
      <li>يتم توصيل المنتجات خلال خدمة التوصيل الخاصة بـ <strong>شركة مارت</strong>.</li>
      <li>مدة التوصيل: <strong>3 - 7 أيام</strong>.</li>
      <li>رسوم التوصيل حسب المنطقة كما في الجدول التالي:</li>
    </ul>

    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>المنطقة</th>
            <th>عادي</th>
            <th>martprime</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>الضفة</td>
            <td>
              <div class="fee">₪20</div>
              <div class="free">مجاني فوق ₪250</div>
            </td>
            <td>
              <div class="fee">₪10</div>
              <div class="free">مجاني فوق ₪200</div>
            </td>
          </tr>
          <tr>
            <td>القدس</td>
            <td>
              <div class="fee">₪30</div>
              <div class="free">مجاني فوق ₪500</div>
            </td>
            <td>
              <div class="fee">₪20</div>
              <div class="free">مجاني فوق ₪400</div>
            </td>
          </tr>
          <tr>
            <td>مناطق 48</td>
            <td>
              <div class="fee">₪65</div>
              <div class="free">مجاني فوق ₪1000</div>
            </td>
            <td>
              <div class="fee">₪35</div>
              <div class="free">مجاني فوق ₪800</div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  {{-- سياسة التبديل --}}
  <section id="exchange" class="card policy-card">
    <div class="card-title">سياسة التبديل</div>
    <ol class="num-list">
      <li>يرجى التأكد من الاحتفاظ بفاتورة الشراء والملصقات المرفقة بالمنتج (الطرد + كود المنتج).</li>
      <li>يُرفع طلب التبديل خلال مدة لا تزيد عن <strong>24 ساعة</strong> من استلام الطرد، والتأكد من حالة المنتج.</li>
      <li>يتم طلب التبديل عبر خدمة الزبائن (الشات) أو الاتصال بخدمة العملاء.</li>
      <li>رسوم التبديل بنفس رسوم التوصيل.</li>
      <li>فحص المنتج عند الاستلام؛ في حال وجود خلل واضح لا تُدفع رسوم إضافية (يُعالجه موظف التوصيل مباشرة).</li>
      <li>يسمح بتبديل المنتج بآخر بنفس السعر، وإن كان أعلى يتم دفع فرق السعر + رسوم التبديل.</li>
      <li>لا يُقبل التبديل إذا كان المنتج مستخدم/منقوص/غير مغلف كما استلم.</li>
      <li>التبديل متاح لكل المنتجات باستثناء العطور/الملابس الداخلية/الإلكترونيات (كالهواتف واللابتوبات).</li>
    </ol>
  </section>

  {{-- سياسة الإرجاع --}}
  <section id="returns" class="card policy-card">
    <div class="card-title">سياسة الإرجاع</div>
    <ol class="num-list">
      <li>يُرفع طلب الإرجاع خلال مدة لا تزيد عن <strong>24 ساعة</strong> من استلام الطرد.</li>
      <li>طلب الإرجاع عبر خدمة الشات المباشر الظاهر أسفل الموقع.</li>
      <li>لا يُقبل الإرجاع في حال فتح أو استخدام المنتج أو إزالة الكرتونة/التغليف.</li>
      <li>يجب أن يكون المنتج كاملاً وغير منقوص وغير مستعمل.</li>
      <li>رسوم الإرجاع: <strong>20 شيكل في الضفة والقدس، و 50 شيكل لمناطق 48</strong>.</li>
      <li>يتم معالجة طلب الإرجاع خلال <strong>5 - 7 أيام</strong> عمل.</li>
      <li>يحق لموظف الشركة فحص المنتج قبل قبول الإرجاع.</li>
      <li>في حال سوء الاستعمال من الزبون تُرفض عملية الإرجاع.</li>
      <li>يتم استرجاع المبلغ للمحفظة/البطاقة خلال <strong>5 أيام</strong> عمل رسمية بعد الموافقة.</li>
    </ol>
  </section>

  {{-- طرق الدفع --}}
  <section id="payment" class="card policy-card">
    <div class="card-title">طرق الدفع</div>
    <ul class="note-list">
      <li>الدفع المتاح: <strong>عند الاستلام</strong> أو عبر <strong>البطاقات الائتمانية/ماستركارد</strong> (عند تفعيلها).</li>
      <li>يتم فحص المنتج من قبل الزبون والتأكد منه قبل الدفع عند الاستلام.</li>
      <li>تظهر طريقة الدفع المتاحة في صفحة إتمام الطلب.</li>
      <li>عملة الموقع شيكل، ويظهر سعر الطرد ورسوم التوصيل بوضوح قبل تأكيد الطلب.</li>
    </ul>
  </section>

  {{-- سياسة الخصوصية --}}
  <section id="privacy" class="card policy-card">
    <div class="card-title">سياسة الخصوصية</div>
    <p class="p-text">
      نلتزم بحماية بياناتك الشخصية وعدم مشاركتها مع أي طرف ثالث إلا للضرورة المتعلقة بإتمام الطلب (شركة التوصيل/الدفع).
      قد نستخدم بيانات الاتصال (مثل رقم الهاتف) للتواصل حول الطلبات، العروض، أو حل المشاكل الفنية.
      باستخدامك الموقع فأنت توافق على سياسة الخصوصية هذه. يمكنك التواصل معنا لأي استفسار أو طلب حذف بياناتك.
    </p>
  </section>

</div>
@endsection

@push('styles')
<style>
  :root{
    --brand:#f68c1f; /* برتقالي قريب من التصميم */
    --soft:#fff7ef;
    --text:#333;
    --muted:#777;
    --card:#fff;
    --border:#eee;
  }
  .policies-page{direction:rtl; margin-top:18px; margin-bottom:40px;}
  .policies-header h1{font-size:28px; font-weight:800; color:var(--text); margin-bottom:12px}
  .quick-tabs{display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px}
  .quick-tabs a{
    padding:8px 14px; border-radius:999px; background:var(--soft); color:#000;
    border:1px solid var(--border); text-decoration:none; font-weight:600
  }
  .quick-tabs a:hover{background:#fff; border-color:#ddd}
  .policy-card{background:var(--card); border:1px solid var(--border); border-radius:12px; padding:18px; margin-bottom:16px}
  .card-title{
    font-weight:800; font-size:20px; margin-bottom:14px;
    position:relative; padding-right:12px
  }
  .card-title:before{
    content:""; position:absolute; right:0; top:6px; width:6px; height:18px; border-radius:3px; background:var(--brand);
  }
  .note-list, .num-list{margin:0 0 12px; color:var(--text)}
  .note-list li{margin:6px 0}
  .num-list{counter-reset:item}
  .num-list li{margin:8px 0; line-height:1.9}
  .table-wrap{overflow:auto}
  .tbl{width:100%; border-collapse:separate; border-spacing:0; min-width:520px}
  .tbl th, .tbl td{border:1px solid var(--border); padding:12px 10px; text-align:center}
  .tbl thead th{background:var(--soft); font-weight:800}
  .fee{font-weight:800; color:#111}
  .free{color:#0b8f37; font-weight:700; font-size:13px}
  .p-text{color:var(--muted); line-height:2}
  @media (max-width:768px){
    .policies-header h1{font-size:22px}
    .card-title{font-size:18px}
  }
  
</style>

@endpush








