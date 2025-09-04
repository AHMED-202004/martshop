<div class="topbar">
  <div class="container">
    <div class="top-links">
      <a href="#"><i class="fa-solid fa-phone"></i> اتصل بنا</a>
    </div>
    <div class="top-actions">
      <a class="btn btn-primary-outline" href="#">تسجيل الدخول</a>
    </div>
  </div>
</div>

<header class="header">
  <div class="container header-inner">
    <a class="logo" href="{{ url('/') }}">
      <img src="{{ asset('assets/img/logo.png') }}" alt="Mart.ps"/>
      <span>Mart.ps</span>
    </a>

    @php
      $dealsUrl = \Illuminate\Support\Facades\Route::has('deals.index') ? route('deals.index') : url('/deals');
      $isHome  = request()->is('/');
      $isDeals = request()->is('deals') || request()->routeIs('deals.*');
    @endphp

    <nav class="main-nav">
      <a href="{{ url('/') }}" class="{{ $isHome ? 'active' : '' }}">الرئيسية</a>
      <a href="{{ $dealsUrl }}" class="{{ $isDeals ? 'active' : '' }}">Super Deals</a>
      <a href="{{ route('new.index') }}" class="{{ request()->routeIs('new.index') ? 'active' : '' }}">وصلنا حديثًا</a>
<a href="{{ route('policies') }}">سياسات الشركة</a>
    <a href="{{ route('faq') }}">أسئلة شائعة</a>

    </nav>
  </div>
</header>
