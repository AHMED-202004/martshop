<!-- Support Chat Widget -->
<div id="support-widget" class="chat-min">
  <!-- زر مصغّر -->
  <button class="chat-fab" id="chatFab" aria-label="فتح الدردشة">
    <span>دردشة</span> <i class="fa-solid fa-magnifying-glass"></i>
  </button>

  <!-- نافذة الدردشة -->
  <div class="chat-box" id="chatBox" aria-live="polite">
    <div class="chat-header">
      <div class="chat-title">دردش معنا</div>
      <div class="chat-actions">
        <button class="chat-minimize" id="chatMinBtn" title="تصغير">−</button>
      </div>
    </div>

    <div class="chat-body" id="chatBody"></div>

    <div class="chat-input">
      <input id="chatInput" type="text" placeholder="اكتب رسالتك هنا..." />
      <button id="chatSend" aria-label="إرسال"><i class="fa-solid fa-paper-plane"></i></button>
    </div>
  </div>
</div>






<script>
(function () {
  const widget   = document.getElementById('support-widget');
  const chatBox  = document.getElementById('chatBox');
  const chatFab  = document.getElementById('chatFab');   // زر فتح الدردشة الصغير
  const chatMin  = document.getElementById('chatMinBtn'); // زر التصغير
  const chatBody = document.getElementById('chatBody');
  const chatInput= document.getElementById('chatInput');
  const chatSend = document.getElementById('chatSend');

  function openChat(prefillText = '') {
    // أزل وضع التصغير وأظهر الصندوق
    widget?.classList.remove('chat-min');
    widget?.classList.add('chat-open');
    chatBox?.classList.add('is-open');

    // عبّي الرسالة لو انطلب
    if (chatInput) {
      if (prefillText) chatInput.value = prefillText;
      chatInput.focus();
      // انزل لآخر الدردشة
      setTimeout(() => chatBody?.scrollTo({ top: chatBody.scrollHeight, behavior: 'smooth' }), 50);
    }
  }

  function minimizeChat() {
    widget?.classList.add('chat-min');
    widget?.classList.remove('chat-open');
    chatBox?.classList.remove('is-open');
  }

  // ربط أزرار الواجهة
  chatFab?.addEventListener('click', () => openChat());
  chatMin?.addEventListener('click', () => minimizeChat());

  // إرسال رسالة (اختياري – هنا بس منظهر الرسالة في الصندوق)
  chatSend?.addEventListener('click', () => {
    const txt = (chatInput?.value || '').trim();
    if (!txt) return;
    // اطبع الرسالة في جسم الدردشة (رسالة مستخدم)
    const me = document.createElement('div');
    me.className = 'msg me';
    me.textContent = txt;
    chatBody?.appendChild(me);
    chatBody?.scrollTo({ top: chatBody.scrollHeight, behavior: 'smooth' });
    chatInput.value = '';
  });

  // خلي الدوال متاحة عالميًا عشان نستدعيها من صفحات المنتجات
  window.openSupportChat = openChat;
})();
</script>
