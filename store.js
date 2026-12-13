document.querySelectorAll('.product-card').forEach((card) => {
  let qty = 1;

  const minusBtn = card.querySelector('.minus');
  const plusBtn = card.querySelector('.plus');
  const display = card.querySelector('.quantity-display');
  const addBtn = card.querySelector('.add-to-cart');

  minusBtn.addEventListener('click', () => {
    if (qty > 1) {
      qty--;
      display.textContent = qty;
    }
  });

  plusBtn.addEventListener('click', () => {
    qty++;
    display.textContent = qty;
  });

  // إضافة للسلة
  addBtn.addEventListener('click', () => {
    const name = card.querySelector('.product-name').textContent;
    const price = card.querySelector('.product-price').textContent;
    const image = card.querySelector('img').src;
    const sellerId = card.dataset.sellerId;

    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    const existing = cart.find(item => item.name === name);
    if (existing) {
      existing.quantity += qty;
    } else {
      cart.push({ name, price, image, quantity: qty, sellerId: sellerId });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount(); // لو عندك دالة للعداد
    showMessage();
  });
});

function showMessage() {
  let x = document.getElementById("msgBox");
  x.className = "show";
  setTimeout(() => { x.className = x.className.replace("show", ""); }, 3000);
}


// كود تحديث عداد السلة
function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem('cart')) || [];
  let totalItems = 0;
  cart.forEach(item => {
    totalItems += item.quantity || 1;
  });
  const cartCountEl = document.getElementById('cart-count');
  if (cartCountEl) {
    cartCountEl.textContent = totalItems;
  }
}

const filterButtons = document.querySelectorAll('.filter-btn');
const productCards = document.querySelectorAll('.product-card');

filterButtons.forEach(button => {
  button.addEventListener('click', function () {
    // إزالة فئة 'active' من جميع الأزرار وإضافتها للزر الحالي
    filterButtons.forEach(btn => btn.classList.remove('active'));
    this.classList.add('active');

    const filterValue = this.dataset.filter; // 'all' أو رقم الـ ID للفئة

    productCards.forEach(card => {
      const cardCategory = card.dataset.category; // ID الفئة للمنتج أو 'none'

      // إظهار أو إخفاء البطاقات بناءً على الفلتر
      if (filterValue === 'all' || filterValue === cardCategory) {
        card.style.display = 'flex'; // اجعلها مرئية
      } else {
        card.style.display = 'none'; // اخفها
      }
    });
  });
});





// تنفيذ عند تحميل الصفحة لأول مرة
document.addEventListener('DOMContentLoaded', updateCartCount);


document.documentElement.style.scrollBehavior = 'smooth';

const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("navLinks");

// عند الضغط على زر الهامبورجر
hamburger.addEventListener("click", () => {
  navLinks.classList.toggle("open");


  if (navLinks.classList.contains("open")) {
    hamburger.innerText = "✕";
  }
  else {
    hamburger.innerText = "☰";
  }
});


document.addEventListener("click", (e) => {

  if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {

    navLinks.classList.remove("open");
    hamburger.innerText = ("☰");
  }


});
