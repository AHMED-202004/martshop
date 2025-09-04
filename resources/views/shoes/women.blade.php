@extends('layouts.app')

@section('title', 'أحذية نسائية')

@section('content')
<div class="container my-4">
    <h1 class="h4 mb-3">أحذية نسائية</h1>

    @if ($products->count())
        <div class="row g-3">
            @foreach ($products as $p)
                {{-- نفس كرت المنتج اللي عندك بالرجالي --}}
                @include('partials.product-card', ['product' => $p])
            @endforeach
        </div>

        <div class="mt-3">
            {{ $products->withQueryString()->links() }}
        </div>
    @else
        <div class="alert alert-info">لا توجد منتجات مطابقة حاليًا.</div>
    @endif
</div>
@endsection
