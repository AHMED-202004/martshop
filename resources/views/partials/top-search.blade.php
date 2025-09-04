{{-- شريط المشتريات + البحث + التصنيفات --}}
<div class="container mt-2 mb-3" dir="rtl">
  <div id="policies-topbar"
       class="d-flex align-items-center gap-3 flex-wrap">

    {{-- زر المشتريات --}}
    <a href="{{ url('/cart') }}"
       class="ts-btn ts-btn-cart d-inline-flex align-items-center px-4 py-2">
      <span class="ms-2">المشتريات</span>
      <svg width="20" height="20" viewBox="0 0 16 16" class="ms-1" fill="currentColor">
        <path d="M0 1a1 1 0 0 1 1-1h1.11a1 1 0 0 1 .97.757L3.89 2H14a1 1 0 0 1 .98 1.197l-1.5 7A1 1 0 0 1 12.5 11H5a1 1 0 0 1-.98-.804L3.11 3H1A1 1 0 0 1 0 2V1z"/>
      </svg>
      <span class="ts-badge ms-2" id="cartCountTop">0</span>
    </a>

    {{-- صندوق البحث --}}
    <form action="{{ url('/search') }}" method="GET" class="flex-grow-1">
      <div class="ts-search d-flex align-items-center">
        <span class="ts-search-icon">
          <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.242.656a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
          </svg>
        </span>
        <input name="q" type="text" class="ts-search-input"
               placeholder="ابحث في مارت..." />
      </div>
    </form>

    {{-- زر التصنيفات --}}
    <button type="button"
            class="ts-btn ts-btn-cats px-4 py-2"
            id="catsProxyBtn" title="التصنيفات">
      <svg width="18" height="18" viewBox="0 0 16 16" class="ms-2" fill="currentColor">
        <path d="M2 2h5v5H2V2zm7 0h5v5H9V2zM2 9h5v5H2V9zm7 0h5v5H9V9z"/>
      </svg>
      التصنيفات
    </button>
  </div>
</div>
