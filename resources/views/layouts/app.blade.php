<!doctype html>
<html lang="ar" dir="rtl">
<head>
  
  <meta charset="utf-8"/>
<meta name="cart-count-url" content="{{ route('cart.count') }}">

  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>@yield('title','Mart.ps')</title>

  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="{{ asset('assets/styles.css') }}">
  @stack('styles')
</head>
<body>
  @include('partials.cart')

  {{-- Topbar + Navbar --}}
  @include('partials.header')

  {{-- Toolbar (بحث + سلة) لكل صفحة تحب تظهره --}}
  @hasSection('toolbar')
    <div class="container" style="padding:10px 0 2px">
      @yield('toolbar')
    </div>
  @endif

  {{-- محتوى الصفحة --}}
  @yield('content')

  @include('partials.chat')

  <script src="{{ asset('assets/app.js') }}" defer></script>
  @stack('scripts')
  @include('partials.footer')

</body>
</html>
