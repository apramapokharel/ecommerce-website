// ===== PRODUCT DATA =====
const products = [
  { id: 1, name: 'Luna Tote', price: 25500, image: 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=500&q=80', badge: 'Best Seller' },
  { id: 2, name: 'Celeste Shoulder', price: 33000, originalPrice: 39000, image: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=500&q=80', badge: 'Sale' },
  { id: 3, name: 'Nova Crossbody', price: 22200, image: 'https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?w=500&q=80' },
  { id: 4, name: 'Aria Mini', price: 18200, image: 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80', badge: 'New' },
];

const newArrivals = [
  { id: 5, name: 'Soleil Bucket', price: 28300, image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80', badge: 'New' },
  { id: 6, name: 'Dusk Clutch', price: 13200, image: 'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?w=500&q=80', badge: 'New' },
  { id: 7, name: 'Ember Hobo', price: 37100, image: 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80', badge: 'New' },
  { id: 8, name: 'Zara Wristlet', price: 10100, image: 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=500&q=80', badge: 'New' },
];

// ===== RENDER PRODUCT CARD =====
function createProductCard(product) {
  const badge = product.badge ? `<span class="product-badge">${product.badge}</span>` : '';
  const priceHTML = product.originalPrice
    ? `<span class="original">Rs ${product.originalPrice.toLocaleString()}</span>Rs ${product.price.toLocaleString()}`
    : `Rs ${product.price.toLocaleString()}`;

  return `
    <div class="product-card" data-id="${product.id}">
      <div class="product-img">
        <img src="${product.image}" alt="${product.name}" loading="lazy" />
        ${badge}
      </div>
      <div class="product-info">
        <h3>${product.name}</h3>
        <p class="price">${priceHTML}</p>
      </div>
    </div>
  `;
}

// ===== INJECT PRODUCTS =====
function renderProducts() {
  const grid    = document.getElementById('productGrid');
  const newGrid = document.getElementById('newArrivalsGrid');
  if (grid)    grid.innerHTML    = products.map(createProductCard).join('');
  if (newGrid) newGrid.innerHTML = newArrivals.map(createProductCard).join('');
}

// ===== MOBILE MENU =====
function initMobileMenu() {
  const hamburger  = document.querySelector('.hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  const closeBtn   = document.getElementById('closeMenu');
  if (!hamburger || !mobileMenu) return;

  hamburger.addEventListener('click', () => mobileMenu.classList.add('open'));
  closeBtn.addEventListener('click',  () => mobileMenu.classList.remove('open'));
  document.addEventListener('click',  (e) => {
    if (!mobileMenu.contains(e.target) && !hamburger.contains(e.target)) {
      mobileMenu.classList.remove('open');
    }
  });
}

// ===== HERO SLIDESHOW =====
function initSlideshow() {
  const slides = document.querySelectorAll('.slide');
  const dots   = document.querySelectorAll('.dot');
  if (!slides.length) return;

  let current = 0;
  let timer;

  function goTo(index) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = (index + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }

  function startAuto() { timer = setInterval(() => goTo(current + 1), 4000); }
  function resetAuto()  { clearInterval(timer); startAuto(); }

  document.querySelector('.slide-btn.next')?.addEventListener('click', () => { goTo(current + 1); resetAuto(); });
  document.querySelector('.slide-btn.prev')?.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
  dots.forEach((dot, i) => dot.addEventListener('click', () => { goTo(i); resetAuto(); }));

  startAuto();
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
  renderProducts();
  initMobileMenu();
  initSlideshow();
});
