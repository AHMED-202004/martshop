@extends('layouts.app')
@section('title', $p['name'])

@section('content')
<div class="container py-4">
  <nav class="mb-3 text-sm text-muted">
    <a href="{{ url('/') }}">الرئيسية</a> <span class="mx-2">›</span>
    <span>المنتج</span>
  </nav>

  <div class="row g-4">
    <div class="col-md-6">
      <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="w-100" style="background:#fafafa;border:1px solid #eee;border-radius:12px">
    </div>
    <div class="col-md-6">
      <h1 class="h4">{{ $p['name'] }}</h1>
      <div class="d-flex align-items-center gap-2 my-2">
        <strong class="text-success fs-5">₪{{ number_format($p['price'],2) }}</strong>
        @if(!empty($p['old_price']) && $p['old_price']>$p['price'])
          <span class="text-muted text-decoration-line-through">₪{{ number_format($p['old_price'],0) }}</span>
        @endif
      </div>

      @if(!empty($p['sizes']))
        <div class="mb-3">
          <div class="mb-1">المقاسات:</div>
          <div class="d-flex flex-wrap gap-2">
            @foreach($p['sizes'] as $s)
              <span class="border rounded px-2 py-1">{{ $s }}</span>
            @endforeach
          </div>
        </div>
      @endif

      <div class="d-flex gap-2 mt-3">
        <button class="btn btn-primary">أضف إلى السلة</button>
        <a href="javascript:history.back()" class="btn btn-outline-secondary">رجوع</a>
      </div>
    </div>
  </div>
</div>
@endsection
