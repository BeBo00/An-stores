document.addEventListener('DOMContentLoaded', function () {
  const cartItemsContainer = document.getElementById('cartItems');
  const checkoutBtn = document.getElementById('checkout');
  const clearBtn = document.getElementById('clear-cart');
  const cartCountEl = document.getElementById('cart-count');
  const cartTotalEl = document.getElementById('cartTotal');

  let cart = JSON.parse(localStorage.getItem('cart')) || [];

  // تحديث عداد السلة
  function updateCartCount() {
    let totalItems = 0;
    cart.forEach(item => totalItems += item.quantity || 1);
    cartCountEl.textContent = totalItems;
  }

  // تحديث الإجمالي
  function updateTotal() {
    let total = 0;
    cart.forEach(item => {
      total += parseFloat(item.price.replace(/[^\d.]/g, '')) * (item.quantity || 1);
    });
    cartTotalEl.innerHTML = `<h3>الإجمالي: ${total.toFixed(2)} جنيه</h3>`;
    updateCartCount();
  }

  // عرض المنتجات
  function renderCart() {
    cartItemsContainer.innerHTML = "";

    if (cart.length === 0) {
      cartItemsContainer.innerHTML = `
        <button id="go-index" style="
        padding: 6px 0px;
    background: #2575fc;
    color: #fff;
    position: relative;
    WIDTH: max-content;
    border: none;
     margin: 0 36rem; 
    border-radius: 5px;
    cursor: pointer;
    text-align: center;">
          😢 No items, Go for shopping now
        </button>`;
      document.getElementById('go-index').addEventListener('click', () => {
        window.location.href = 'index.html';
      });
      cartTotalEl.innerHTML = "";
      updateCartCount();
      return;
    }

    cart.forEach((product, index) => {
      const item = document.createElement('div');
      item.className = 'item';

      item.innerHTML = `
        <img src="${product.image}" alt="${product.name}" style="width:80px;height:80px;border-radius:8px;object-fit:cover;">
        <div>
          <strong>${product.name}</strong><br>
          <span>${product.price}</span><br>
          <div class="qty-wrapper" data-index="${index}" style="display:inline-flex;align-items:center;margin-top:5px;">
            <button class="minus">-</button>
            <span class="qty-display" style="margin:0 10px;font-weight:bold;">${product.quantity || 1}</span>
            <button class="plus">+</button>
          </div>
          <br>
          <button class="remove-btn" data-index="${index}" style="margin-top:5px;background:#d71d1d;color:white;border:none;padding:6px 12px;border-radius:5px;cursor:pointer;">🗑 حذف</button>
        </div>
      `;

      cartItemsContainer.appendChild(item);
    });

    updateTotal();
  }

  // ✅ Events على الكارت
  cartItemsContainer.addEventListener('click', function (e) {
    if (e.target.classList.contains('minus')) {
      const index = e.target.closest('.qty-wrapper').dataset.index;
      if (cart[index].quantity > 1) {
        cart[index].quantity--;
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
      }
    }

    if (e.target.classList.contains('plus')) {
      const index = e.target.closest('.qty-wrapper').dataset.index;
      cart[index].quantity++;
      localStorage.setItem('cart', JSON.stringify(cart));
      renderCart();
    }

    if (e.target.classList.contains('remove-btn')) {
      const index = e.target.dataset.index;
      cart.splice(index, 1);
      localStorage.setItem('cart', JSON.stringify(cart));
      renderCart();
    }
  });

  // ✅ زرار الدفع
  checkoutBtn.addEventListener('click', function () {
    if (cart.length === 0) {
      showMsg("🤨مفبش حاجة تشتريها اساسا🤨");
      return;
    }

    const date = new Date();
    const orderId = "ORD-" + date.getFullYear() + (date.getMonth() + 1) + date.getDate() + "-" + Math.floor(Math.random() * 1000);

    let total = cart.reduce((sum, item) => sum + (parseFloat(item.price.replace(/[^\d.]/g, '')) * (item.quantity || 1)), 0);

    const orderData = { orderId, items: cart, total };

    localStorage.setItem("lastOrder", JSON.stringify(orderData));

    showMsg("جاري التحويل لصفحة الدفع...");
    setTimeout(() => {
      const form = document.createElement("form");
      form.method = "POST";
      form.action = "checkout.php";

      const input = document.createElement("input");
      input.type = "hidden";
      input.name = "orderData";
      input.value = JSON.stringify(orderData);

      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }, 2000);
  });

  // ✅ مسح السلة
  clearBtn.addEventListener('click', function () {
    if (cart.length === 0) {
      showMsg("😅السله فاضيه اصلا😅");
      return;
    }
    localStorage.removeItem('cart');
    cart = [];
    renderCart();
    showMsg("✅ تم افراغ السلة");
  });

  // ✅ رسالة منبثقة
  function showMsg(text) {
    let x = document.getElementById("msgBox");
    x.textContent = text;
    x.className = "show";
    setTimeout(() => { x.className = x.className.replace("show", ""); }, 3000);
  }

  // أول تشغيل
  renderCart();
});
