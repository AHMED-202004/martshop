<div class="toolbar">
  <div class="container toolbar-inner">
    {{-- السلة: يسار شريط البحث --}}
    <a href="{{ url('/cart') }}" class="header-cart" id="headerCart">
      <span class="badge" id="cartCountTop">0</span>
      <i class="fa-solid fa-cart-shopping"></i>
      <span class="title">المشتريات</span>
    </a>

    

      <div class="search-bar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث في مارت..." />
        <button aria-label="بحث"><i class="fa-solid fa-magnifying-glass"></i></button>
      </div>
    </form>
  </div>
</div>
