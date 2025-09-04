/* =======================
   1) سلايدر تلقائي + أسهم + مؤشرات + لمس/كيبورد
   ======================= */
(function () {
  const slider = document.getElementById('slider');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('.slide'));
  const prev = document.getElementById('prev');
  const next = document.getElementById('next');
  const hasMany = slides.length > 1;
  if (!slides.length) return;

  // مؤشرات (dots)
  let dotsWrap = slider.querySelector('.dots');
  if (!dotsWrap && hasMany) {
    dotsWrap = document.createElement('div');
    dotsWrap.className = 'dots';
    dotsWrap.style.cssText = 'position:absolute;left:50%;transform:translateX(-50%);bottom:12px;display:flex;gap:8px;';
    dotsWrap.innerHTML = slides.map((_,k)=>(
      `<button data-dot="${k}" style="width:10px;height:10px;border-radius:50%;border:none;opacity:.5;cursor:pointer;"></button>`
    )).join('');
    slider.appendChild(dotsWrap);
  }
  const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('[data-dot]')) : [];

  let i = 0, timer = null, paused = false;

  function setDot(idx){
    dots.forEach((d,k)=>{
      d.style.background = (k===idx ? '#fff' : '#000');
      d.style.opacity = (k===idx ? '1' : '.35');
    });
  }

  function show(idx) {
    slides.forEach((s, k) => s.classList.toggle('active', k === idx));
    setDot(idx);
    i = idx;
  }
  function nextSlide() { show((i + 1) % slides.length); }
  function prevSlide() { show((i - 1 + slides.length) % slides.length); }

  function autoplay() {
    if (!hasMany) return;
    clearInterval(timer);
    if (!paused) timer = setInterval(nextSlide, 5000);
  }
  function restart() {
    clearInterval(timer);
    autoplay();
  }

  if (next) next.addEventListener('click', () => { nextSlide(); restart(); });
  if (prev) prev.addEventListener('click', () => { prevSlide(); restart(); });

  if (dots.length){
    dots.forEach(d=> d.addEventListener('click', ()=>{
      const idx = +d.dataset.dot;
      show(idx); restart();
    }));
  }

  // إيقاف أثناء المرور بالماوس
  slider.addEventListener('mouseenter', ()=>{ paused = true; clearInterval(timer); });
  slider.addEventListener('mouseleave', ()=>{ paused = false; autoplay(); });

  // إيقاف عند إخفاء التبويب
  document.addEventListener('visibilitychange', ()=>{
    paused = document.hidden;
    paused ? clearInterval(timer) : autoplay();
  });

  // لمس (سحب)
  let startX = null;
  slider.addEventListener('touchstart', (e)=>{ startX = e.touches[0].clientX; }, {passive:true});
  slider.addEventListener('touchend', (e)=>{
    if (startX == null) return;
    const dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 40){
      dx < 0 ? nextSlide() : prevSlide();
      restart();
    }
    startX = null;
  });

  // أسهم الكيبورد
  document.addEventListener('keydown', (e)=>{
    if (e.key === 'ArrowLeft'){ e.preventDefault(); nextSlide(); restart(); }
    if (e.key === 'ArrowRight'){ e.preventDefault(); prevSlide(); restart(); }
  });

  show(0);
  autoplay();
})();

/* ===========================================
   2) سلة المشتريات (عائمة + سلة الهيدر متزامنين)
   - يدعم أزرار عامة: أي عنصر عليه data-add-to-cart و data-price
   =========================================== */
(function () {
  const countEl  = document.getElementById('cartCount');     // شارة السلة العائمة
  const metaEl   = document.getElementById('cartMeta');      // (فارغة) أو المجموع
  const countTop = document.getElementById('cartCountTop');  // شارة سلة الهيدر

  function fmt(n) { return '₪' + Number(n || 0).toFixed(2); }

  function load() {
    const c = parseInt(localStorage.getItem('cart_count') || '0', 10);
    const t = parseFloat(localStorage.getItem('cart_total') || '0');

    if (countEl)  countEl.textContent  = c;
    if (countTop) countTop.textContent = c;

    if (metaEl) metaEl.textContent = c > 0 ? `${fmt(t)} • ${c} منتج` : '(فارغة)';
  }

  // نداءات عامة
  window.updateCart = function (deltaPrice) {
    const c = parseInt(localStorage.getItem('cart_count') || '0', 10) + 1;
    const t = parseFloat(localStorage.getItem('cart_total') || '0') + (parseFloat(deltaPrice) || 0);
    localStorage.setItem('cart_count', c);
    localStorage.setItem('cart_total', t);
    load();
  };
  // مفيد للتجربة/التنظيف
  window.resetCart = function(){
    localStorage.removeItem('cart_count');
    localStorage.removeItem('cart_total');
    load();
  };

  // ربط تلقائي بأي زر إضافة للسلة: <button data-add-to-cart data-price="49.99">
  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('[data-add-to-cart]');
    if (!btn) return;
    const price = parseFloat(btn.dataset.price) || 0;
    window.updateCart(price);
  });

  load();
})();

/* ==========================
   3) ودجت دردشة الدعم البسيط
   - الرد التلقائي لأول رسالة في كل "جلسة متصفح" (sessionStorage)
   ========================== */
(function () {
  const root  = document.getElementById('support-widget');
  if (!root) return;

  const fab   = document.getElementById('chatFab');
  const box   = document.getElementById('chatBox');
  const min   = document.getElementById('chatMinBtn');
  const body  = document.getElementById('chatBody');
  const input = document.getElementById('chatInput');
  const send  = document.getElementById('chatSend');

  // نفضّل sessionStorage حتى يحصل الترحيب في كل جلسة تصفّح جديدة
  const STORE = (function(){ try { return window.sessionStorage || window.localStorage; } catch { return window.localStorage; }})();
  const STATE_KEY = 'chat_widget_state';      // 'open' | 'min'
  const FIRST_KEY = 'chat_widget_first_sent'; // تم إرسال أول رسالة

  function setState(s) {
    STORE.setItem(STATE_KEY, s);
    root.className = (s === 'open' ? 'chat-open' : 'chat-min');
  }
  function getState() { return STORE.getItem(STATE_KEY) || 'min'; }
  setState(getState());

  if (fab) fab.addEventListener('click', () => setState('open'));
  if (min) min.addEventListener('click', () => setState('min'));

  function addMsg(text, who = 'bot') {
    if (!body) return;
    const d = document.createElement('div');
    d.className = 'msg ' + who;
    d.textContent = text;
    body.appendChild(d);
    body.scrollTop = body.scrollHeight;
  }

  function sendMsg() {
    if (!input) return;
    const txt = (input.value || '').trim();
    if (!txt) return;

    addMsg(txt, 'user');
    input.value = '';

    // رد تلقائي على أول رسالة فقط في هذه الجلسة
    const first = STORE.getItem(FIRST_KEY);
    if (!first) {
      setTimeout(() => {
        addMsg('أهلًا وسهلًا بكم في مارت، كيف نستطيع أن نُسعد بخدمتكم؟');
      }, 500);
      STORE.setItem(FIRST_KEY, '1');
    }
  }

  if (send)  addSafe(send,  'click', sendMsg);
  if (input) addSafe(input, 'keydown', (e) => {
    if (e.key === 'Enter') { e.preventDefault(); sendMsg(); }
  });

  function addSafe(el, ev, fn){ try{ el.addEventListener(ev, fn); }catch{} }
})();

/* =====================================
   4) Mega Menu للـ Categories (Hover/Focus)
   ===================================== */
(function(){
  const list = document.getElementById('catList');
  const mega = document.getElementById('megaMenu');
  const content = document.getElementById('megaContent');
  if(!list || !mega || !content) return;

  // بيانات الأعمدة والروابط (عدّل الروابط حسب مساراتك)
  const DATA = {
    shoes:{
      cols:[
        {title:'أحذية رجالية', items:[
          ['رياضي','/c/shoes/men/sport'],
          ['رسمية وكلاسيك','/c/shoes/men/formal'],
          ['بسطاير/جزمة','/c/shoes/men/boots'],
          ['كاجوال','/c/shoes/men/casual'],
          ['توبي سايدر','/c/shoes/men/topsider'],
          ['أحذية طبية','/c/shoes/men/medical'],
          ['صنادل و شباشب','/c/shoes/men/sandals'],
        ]},
        {title:'أحذية نسائية', items:[
          ['أحذية رياضية','/c/shoes/women/sport'],
          ['جزم وبسطاير','/c/shoes/women/boots'],
          ['روبي و كعب','/c/shoes/women/heels'],
          ['أحذية طبية','/c/shoes/women/medical'],
          ['بابيه و زفاف','/c/shoes/women/bridal'],
          ['كاجوال','/c/shoes/women/casual'],
          ['صنادل و شباشب','/c/shoes/women/sandals'],
        ]},
        {title:'أحذية أطفال', items:[
          
        ]},
      ]
    },
    clothing:{
      cols:[
        {title:'ملابس رجالي', items:[
          ['بناطيل جينز','/c/clothing/men/jeans'],
          ['بناطيل كاجوال','/c/clothing/men/pants'],
          ['بناطيل رياضية','/c/clothing/men/sport'],
          ['شورتات','/c/clothing/men/shorts'],
          ['قمصان','/c/clothing/men/shirts'],
          ['تيشرتات','/c/clothing/men/tshirts'],
          ['بيجامات','/c/clothing/men/pajamas'],
          ['جاكيتات ومعاطف','/c/clothing/men/jackets'],
          ['ملابس داخلية','/c/clothing/men/underwear'],
        ]},
        {title:'ملابس نسائي', items:[
          ['الملابس الداخلية','/c/clothing/women/underwear'],
          ['ملابس بيتية','/c/clothing/women/homewear'],
          ['بيجامات','/c/clothing/women/pajamas'],
          ['جاكيتات ومعاطف','/c/clothing/women/jackets'],
          ['بلوز وقمصان','/c/clothing/women/tops'],
          ['عبايات','/c/clothing/women/abayas'],
          ['فساتين','/c/clothing/women/dresses'],
        ]},
        {title:'ملابس أطفال', items:[
          ['بيجامات وأطقم','/c/clothing/kids/sets'],
          ['بلوز وقمصان','/c/clothing/kids/tops'],
          ['فساتين','/c/clothing/kids/dresses'],
          ['سترات وجاكيتات','/c/clothing/kids/jackets'],
          ['بناطيل و شورتات','/c/clothing/kids/bottoms'],
          ['ملابس داخلية','/c/clothing/kids/underwear'],
          ['كوفليات ومناشف','/c/clothing/kids/blankets'],
        ]},
      ]
    },
    perfumes:{
      cols:[
        {title:'عطور رجالية', items:[
          ['عطور رجالية','/c/perfume/men'],
          ['معطرات الجو والفراش','/c/perfume/air'],
          ['بخور','/c/perfume/bukhoor'],
        ]},
        {title:'عطور نسائية', items:[
          ['عطور نسائية','/c/perfume/women'],
          ['عطور للشعر','/c/perfume/hair'],
          ['معطرات الجسم ومزيل العرق','/c/perfume/body'],
        ]},
      ]
    },
    beauty:{
      cols:[
        {title:'الجمال', items:[
          ['مكياج الشفاه','/c/beauty/makeup/lips'],
          ['مكياج العيون','/c/beauty/makeup/eyes'],
          ['مكياج الوجه','/c/beauty/makeup/face'],
          ['طلاء الأظافر','/c/beauty/nails'],
        ]},
        {title:'MART HERB', items:[
          ['العناية بالبشرة','/c/beauty/skin'],
          ['العناية بالجسم','/c/beauty/body'],
          ['العناية بالشعر','/c/beauty/hair'],
          ['العناية بالفم والأسنان','/c/beauty/oral'],
          ['العناية بالأظافر','/c/beauty/nailcare'],
          ['العناية بالقدم','/c/beauty/foot'],
        ]},
        {title:'', items:[]},
      ]
    },
    watches:{
      cols:[
        {title:'ساعات رجالية', items:[
          ['ساعات جلدية','/c/watches/men/leather'],
          ['ساعات معدنية','/c/watches/men/metal'],
        ]},
        {title:'ساعات نسائية', items:[
          ['ساعات جلدية','/c/watches/women/leather'],
          ['ساعات معدنية','/c/watches/women/metal'],
        ]},
        {title:'ساعات ذكية', items:[
          ['ساعات ذكية','/c/watches/smart'],
        ]},
      ]
    },
    electronics:{
      cols:[
        {title:'موبايلات وأجهزة لوحية', items:[
          ['SAMSUNG','/c/electronics/phones/samsung'],
          ['iPhone','/c/electronics/phones/iphone'],
          ['Xiaomi','/c/electronics/phones/xiaomi'],
          ['NOKIA','/c/electronics/phones/nokia'],
          ['Oppo','/c/electronics/phones/oppo'],
          ['Realme','/c/electronics/phones/realme'],
        ]},
        {title:'لابتوب وكمبيوتر', items:[
          ['لابتوب','/c/electronics/laptops'],
          ['كمبيوتر مكتبي','/c/electronics/desktops'],
          ['اكسسوارات الكمبيوتر','/c/electronics/pc-accessories'],
        ]},
        {title:'سماعات & اكسسوارات الهواتف', items:[
          ['سماعات','/c/electronics/audio'],
          ['شواحن وكابلات','/c/electronics/cables'],
          ['أغطية وحمايات','/c/electronics/cases'],
        ]},
      ]
    },
    bags:{
      cols:[
        {title:'اكسسوارات رجال', items:[
          ['محافظ رجالية','/c/bags/wallets-men'],
          ['أحزمة','/c/bags/belts'],
          ['نظارات شمسية','/c/bags/sunglasses'],
        ]},
        {title:'شنط وإكسسوارات', items:[
          ['شنط كتف','/c/bags/shoulder'],
          ['شنط لابتوب','/c/bags/laptop'],
          ['شنط رياضية','/c/bags/sport'],
          ['محافظ نسائية','/c/bags/wallets-women'],
          ['اكسسوارات للنساء','/c/bags/accessories-women'],
        ]},
        {title:'مدرسة وقرطاسية', items:[
          ['حقائب مدرسية','/c/bags/school'],
          ['قرطاسية','/c/bags/stationery'],
          ['اكسسوارات أخرى','/c/bags/others'],
        ]},
      ]
    },
    kids:{
      cols:[
        {title:'الألعاب', items:[
          ['ألعاب تعليمية','/c/kids/games/educational'],
          ['ألعاب تركيب','/c/kids/games/blocks'],
          ['دمى ومجسمات','/c/kids/games/dolls'],
        ]},
        {title:'مستلزمات الأطفال والرضّع', items:[
          ['عربات وكراسي','/c/kids/baby/strollers'],
          ['حفاظات ومناديل','/c/kids/baby/diapers'],
          ['رضّاعات ولوازم','/c/kids/baby/feeding'],
        ]},
        {title:'', items:[]},
      ]
    },
    sporthealth:{
      cols:[
        {title:'الرياضة', items:[
          ['شيكرات ومطارات','/c/sport/shakers'],
          ['مكملات غذائية وبروتين','/c/sport/supplements'],
          ['جيم في بيتك','/c/sport/home-gym'],
          ['منتجات كرة القدم','/c/sport/football'],
          ['رياضات أخرى','/c/sport/other'],
        ]},
        {title:'الصحة', items:[
          ['مشدات وأحزمة طبية','/c/health/braces'],
          ['أجهزة مساج وتدليك','/c/health/massage'],
          ['العناية الشخصية','/c/health/personal'],
          ['مخدات ومساند طبية','/c/health/pillows'],
          ['ضبانات','/c/health/insoles'],
          ['مستلزمات طبية','/c/health/supplies'],
        ]},
        {title:'', items:[]},
      ]
    },
    home:{
      cols:[
        {title:'اكسسوارات المنزل', items:[
          ['اكسسوارات مكتبية','/c/home/office'],
          ['أدوات و مستلزمات للمطبخ','/c/home/kitchen'],
          ['مستلزمات التنظيف','/c/home/cleaning'],
        ]},
        {title:'مفروشات', items:[
          ['ستائر وبرداي','/c/home/curtains'],
          ['مستلزمات واكسسوارات الحمام','/c/home/bath'],
          ['مناشف وبشاكير','/c/home/towels'],
          ['كراسي وطاولات','/c/home/tables'],
          ['بطانيات و أغطية','/c/home/blankets'],
          ['رفوف و ديكورات منزلية','/c/home/decor'],
          ['سلال','/c/home/baskets'],
          ['مخدات','/c/home/pillows'],
        ]},
        {title:'الإنارة والحديقة', items:[
          ['إنارة','/c/home/lighting'],
          ['منتجات الحديقة','/c/home/garden'],
          ['مستلزمات الحيوانات','/c/home/pets'],
          ['كهربائيات المنزل','/c/home/appliances'],
        ]},
      ]
    },
    books:{
      cols:[
        {title:'كتب و روايات', items:[
          ['كتب تعليمية','/c/books/education'],
          ['روايات وقصص','/c/books/novels'],
        ]},
        {title:'', items:[]},
        {title:'', items:[]},
      ]
    },
  };

  function render(cat){
    const d = DATA[cat];
    if(!d){ mega.classList.remove('show'); return; }
    content.innerHTML = d.cols.map(col => `
      <div class="col">
        ${col.title ? `<div class="col-title">${col.title}</div>` : ''}
        <ul>
          ${col.items.map(([t,href])=>`<li><a href="${href}">${t}</a></li>`).join('')}
        </ul>
      </div>
    `).join('');
    mega.classList.add('show');
  }

  let hideTimer=null;
  list.querySelectorAll('li[data-cat]').forEach(li=>{
    li.addEventListener('mouseenter', ()=>{ clearTimeout(hideTimer); render(li.dataset.cat); });
    li.addEventListener('focusin',   ()=>{ clearTimeout(hideTimer); render(li.dataset.cat); });
    // لمس على الموبايل: افتح/اقفل
    li.addEventListener('touchstart', (e)=>{ e.preventDefault(); render(li.dataset.cat); });
  });

  function scheduleHide(){ hideTimer = setTimeout(()=> mega.classList.remove('show'), 220); }
  list.addEventListener('mouseleave', scheduleHide);
  mega.addEventListener('mouseenter', ()=> clearTimeout(hideTimer));
  mega.addEventListener('mouseleave', scheduleHide);

  // إغلاق عند الضغط خارجها أو زر ESC
  document.addEventListener('click', (e)=>{
    if (!mega.classList.contains('show')) return;
    const within = e.target.closest('#megaMenu') || e.target.closest('#catList [data-cat]');
    if (!within) mega.classList.remove('show');
  });
  document.addEventListener('keydown', (e)=>{
    if (e.key === 'Escape') mega.classList.remove('show');
  });
})();

/* ===========================================
   5) فلاتر صفحة Super Deals - إرسال تلقائي
   يشتغل فقط إذا وجد الفورم #filtersForm
   =========================================== */
(function () {
  const form = document.getElementById('filtersForm');
  if (!form) return; // لو مش بصفحة الديلز، اطلع

  // أي تغيير (checkbox/radio/select) يرسل الفورم
  const inputs = form.querySelectorAll('input[type="checkbox"], input[type="radio"], select');
  const submit = () => (form.requestSubmit ? form.requestSubmit() : form.submit());
  inputs.forEach(el => el.addEventListener('change', submit));

  // (اختياري) لو عندك زر Reset داخل الفورم خليه يعمل تنظيف سريع بدل ريفرش كامل
  const resetBtn = form.querySelector('a.btn, button[type="reset"]');
  if (resetBtn && resetBtn.tagName === 'BUTTON') {
    resetBtn.addEventListener('click', () => {
      form.reset();
      submit();
    });
  }

  // (اختياري) دعم زر "التصنيفات" الصغير لو ضفته بالصفحة
  const toggle = document.getElementById('catsToggle');
  const panel  = document.getElementById('catsPanel');
  if (toggle && panel) {
    toggle.addEventListener('click', () => panel.classList.toggle('show'));
    document.addEventListener('click', (e) => {
      if (!panel.contains(e.target) && !toggle.contains(e.target)) panel.classList.remove('show');
    });
  }
})();



(function(){
  // أنشئ المودال مرة واحدة
  let mask = document.createElement('div');
  mask.className = 'qv-mask';
  mask.innerHTML = `
    <div class="qv-panel">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <div style="font-weight:800">عرض سريع</div>
        <button class="qv-close" aria-label="إغلاق">إغلاق</button>
      </div>
      <div class="qv-grid">
        <img class="qv-img" src="" alt="">
        <div>
          <h3 class="qv-title"></h3>
          <div class="qv-price">
            <strong class="qv-now" style="font-size:20px"></strong>
            <span class="qv-old"></span>
          </div>
          <div class="qv-brand" style="color:#777;margin-bottom:8px"></div>

          <div class="qv-chunk">
            <div style="font-weight:700; margin-bottom:6px">المقاسات</div>
            <div class="qv-chips"></div>
          </div>

          <div class="qv-actions">
            <a class="btn btn-primary-outline" target="_self">فتح صفحة المنتج</a>
            <button class="btn" data-add-to-cart data-price="0">أضف للسلة</button>
          </div>
        </div>
      </div>
    </div>`;
  document.body.appendChild(mask);

  function money(n){ return '₪' + Number(n||0).toFixed(2); }
  function show(data){
    mask.querySelector('.qv-img').src = data.img;
    mask.querySelector('.qv-img').alt = data.name;
    mask.querySelector('.qv-title').textContent = data.name;
    mask.querySelector('.qv-brand').textContent = data.brand ? ('الماركة: ' + data.brand) : '';

    const now = data.hasSale ? data.sale : data.price;
    mask.querySelector('.qv-now').textContent = money(now);
    mask.querySelector('.qv-old').textContent = data.hasSale ? money(data.price) : '';
    mask.querySelector('.qv-old').style.display = data.hasSale ? 'inline' : 'none';

    // المقاسات
    const chips = mask.querySelector('.qv-chips');
    chips.innerHTML = '';
    (data.sizes_alpha||[]).forEach(s=>{
      const b = document.createElement('span'); b.className='qv-chip'; b.textContent = s; chips.appendChild(b);
    });
    (data.sizes_num||[]).forEach(s=>{
      const b = document.createElement('span'); b.className='qv-chip'; b.textContent = s; chips.appendChild(b);
    });

    // روابط وأزرار
    mask.querySelector('.qv-actions a').href = data.url;
    const addBtn = mask.querySelector('[data-add-to-cart]');
    addBtn.dataset.price = now; // لكي يقرأها سكربت السلة لديك
    addBtn.textContent = 'أضف للسلة ' + money(now);

    mask.style.display = 'block';
  }
  function hide(){ mask.style.display = 'none'; }

  mask.addEventListener('click', (e)=>{ if(e.target.classList.contains('qv-mask')) hide(); });
  mask.querySelector('.qv-close').addEventListener('click', hide);

  // فتح العرض السريع
  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('.qv-btn');
    if(!btn) return;
    const data = JSON.parse(btn.dataset.qv || '{}');
    show(data);
  });

  // للموبايل: لمس الصورة يفتح العرض السريع
  document.addEventListener('touchstart', (e)=>{
    const wrap = e.target.closest('.product-card .img-wrap');
    if(!wrap) return;
    const quickBtn = wrap.querySelector('.qv-btn');
    if(quickBtn){
      const data = JSON.parse(quickBtn.dataset.qv || '{}');
      show(data);
    }
  }, {passive:true});

})();















// ==== Cart Count from Server ====
(function () {
  // لو حاب تغيّر الرابط، عدّله هنا:
var COUNT_URL = document.querySelector('meta[name="cart-count-url"]')?.content || '/cart/count';

  async function refreshCartCount() {
    try {
      const res = await fetch(COUNT_URL, { cache: 'no-store', credentials: 'same-origin' });
      if (!res.ok) throw new Error('bad status');
      const data = await res.json();
      const n = Number(data.count || 0);

      // حدّث كل الشارات المحتملة
      
    } catch (e) {
      // تجاهل بهدوء لو ما كان في مسار أو أي خطأ مؤقت
      // console.debug('refreshCartCount failed', e);
    }
  }

  // على التحميل + عند الرجوع للتبويب
  document.addEventListener('DOMContentLoaded', refreshCartCount);
  document.addEventListener('visibilitychange', function () {
    if (!document.hidden) refreshCartCount();
  });

  // متاح تناديه يدويًا بعد إضافة للسلة
  window.refreshCartCount = refreshCartCount;
})();









