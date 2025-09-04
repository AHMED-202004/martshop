@extends('layouts.app')
@section('title','التصنيفات - Mart.ps')

@section('content')
<div class="container" style="padding:18px 0">
  <h1 style="margin:0 0 12px;font-weight:800">التصنيفات</h1>

  <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:14px">
    @foreach($roots as $r)
      <a href="{{ url('/c/'.$r['slug']) }}" style="display:block;background:#fff;border:1px solid #eee;border-radius:12px;padding:16px;text-align:center;transition:.18s">
        <div style="font-weight:800">{{ $r['title'] }}</div>
        <div style="color:#777;font-size:13px;margin-top:6px">عرض الخيارات</div>
      </a>
    @endforeach
  </div>
</div>
@endsection
