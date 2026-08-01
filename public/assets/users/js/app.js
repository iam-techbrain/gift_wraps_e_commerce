const ROOT = location.pathname.includes("/pages/products/")
  ? "../../"
  : location.pathname.includes("/pages/")
    ? "../"
    : "";
const STORE = "giftswraps";
const money = (n) =>
  new Intl.NumberFormat("en-IN", {
    style: "currency",
    currency: "INR",
    maximumFractionDigits: 0,
  }).format(n);
const read = (k, d = []) => {
  try {
    return JSON.parse(
      localStorage.getItem(`${STORE}_${k}`) || JSON.stringify(d),
    );
  } catch {
    return d;
  }
};
const write = (k, v) => {
  localStorage.setItem(`${STORE}_${k}`, JSON.stringify(v));
  updateCounts();
};
const getCart = () => read("cart");
const saveCart = (v) => write("cart", v);
const getWish = () => read("wish");
const saveWish = (v) => write("wish", v);
const getUser = () => read("user", null);
function productFrom(el) {
  const c = el.closest("[data-id]");
  if (!c) return null;
  return {
    id: Number(c.dataset.id),
    name: c.dataset.name,
    price: Number(c.dataset.price),
    mrp: Number(c.dataset.mrp),
    stock: Number(c.dataset.stock),
    img: c.dataset.image,
    category: c.dataset.category,
    occasion: c.dataset.occasion,
    relation: c.dataset.relation,
    rating: Number(c.dataset.rating),
    url: c.dataset.url || `${ROOT}pages/products/product-${c.dataset.id}.html`,
  };
}
function showToast(msg, type = "dark") {
  const t = document.createElement("div");
  t.className = `toast ${type === "success" ? "toast-success" : ""}`;
  t.innerHTML = `<span>${type === "success" ? "✓" : "✦"}</span>${msg}`;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 2200);
}
function addProduct(p, qty = 1, personalization = "") {
  if (!p) return;
  const cart = getCart(),
    safe = Math.max(1, Math.min(Number(qty) || 1, p.stock || 99)),
    x = cart.find(
      (i) => i.id === p.id && i.personalization === personalization,
    );
  if (x) x.qty = Math.min(x.qty + safe, p.stock || 99);
  else cart.push({ ...p, qty: safe, personalization });
  saveCart(cart);
  showToast("Gift added to cart", "success");
}
function buyProduct(p, qty = 1, personalization = "") {
  addProduct(p, qty, personalization);
  location.href = `${ROOT}pages/checkout.html`;
}
function removeCart(id, personalization = "") {
  saveCart(
    getCart().filter(
      (i) => !(i.id === id && i.personalization === personalization),
    ),
  );
  window.renderCartPage?.();
}
function changeQty(id, delta, personalization = "") {
  const c = getCart(),
    x = c.find((i) => i.id === id && i.personalization === personalization);
  if (!x) return;
  x.qty = Math.max(1, Math.min(x.stock || 99, x.qty + delta));
  saveCart(c);
  window.renderCartPage?.();
}
function toggleWish(p) {
  let w = getWish();
  const found = w.some((x) => x.id === p.id);
  w = found ? w.filter((x) => x.id !== p.id) : [...w, p];
  saveWish(w);
  showToast(found ? "Removed from wishlist" : "Saved to wishlist", "success");
  syncWishButtons();
}
function updateCounts() {
  document
    .querySelectorAll("[data-cart-count]")
    .forEach((e) => (e.textContent = getCart().reduce((s, i) => s + i.qty, 0)));
  document
    .querySelectorAll("[data-wish-count]")
    .forEach((e) => (e.textContent = getWish().length));
}
function syncWishButtons() {
  const ids = new Set(getWish().map((x) => x.id));
  document.querySelectorAll('[data-action="wishlist"]').forEach((b) => {
    const p = productFrom(b);
    b.textContent = p && ids.has(p.id) ? "♥" : "♡";
  });
}
async function loadComponents() {
  for (const [id, file] of [
    ["site-header", "header"],
    ["site-footer", "footer"],
  ]) {
    const mount = document.getElementById(id);
    if (!mount) continue;
    try {
      const r = await fetch(`${ROOT}components/${file}.html`);
      mount.innerHTML = (await r.text()).replaceAll("{{ROOT}}", ROOT);
    } catch {
      mount.innerHTML = `<p style="padding:15px;text-align:center">Run this project through a local server.</p>`;
    }
  }
  const u = getUser(),
    a = document.querySelector("[data-account-link]");
  if (u && a) {
    a.href = `${ROOT}pages/profile.html`;
    a.innerHTML = `👤<small>${u.name.split(" ")[0]}</small>`;
  }
  updateCounts();
}
function initReveal() {
  if (!("IntersectionObserver" in window)) {
    document
      .querySelectorAll(".reveal")
      .forEach((x) => x.classList.add("visible"));
    return;
  }
  const io = new IntersectionObserver(
    (es) =>
      es.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("visible");
          io.unobserve(e.target);
        }
      }),
    { threshold: 0.08 },
  );
  document
    .querySelectorAll(".reveal:not(.visible)")
    .forEach((x) => io.observe(x));
}
function initTilt() {
  document
    .querySelectorAll(".product-card,.category-card,.panel,.detail-image")
    .forEach((card) => {
      if (card.dataset.tiltReady) return;
      card.dataset.tiltReady = "1";
      card.addEventListener("mousemove", (e) => {
        if (
          innerWidth < 900 ||
          matchMedia("(prefers-reduced-motion: reduce)").matches
        )
          return;
        const r = card.getBoundingClientRect(),
          x = (e.clientX - r.left) / r.width - 0.5,
          y = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform = `translateY(-8px) rotateX(${-y * 3.5}deg) rotateY(${x * 4}deg)`;
      });
      card.addEventListener("mouseleave", () => (card.style.transform = ""));
    });
}
function logout() {
  localStorage.removeItem(`${STORE}_user`);
  showToast("Logged out", "success");
  setTimeout(() => (location.href = `${ROOT}index.html`), 400);
}
document.addEventListener("click", (e) => {
  const b = e.target.closest("[data-action]");
  if (b) {
    const p = productFrom(b);
    if (b.dataset.action === "add-cart") addProduct(p);
    if (b.dataset.action === "buy-now") buyProduct(p);
    if (b.dataset.action === "wishlist") toggleWish(p);
  }
  if (e.target.closest("[data-menu-toggle]"))
    document.querySelector(".main-nav")?.classList.toggle("open");
});
document.addEventListener("submit", (e) => {
  if (e.target.matches("[data-newsletter]")) {
    e.preventDefault();
    showToast("You are subscribed!", "success");
    e.target.reset();
  }
});
document.addEventListener("DOMContentLoaded", async () => {
  await loadComponents();
  updateCounts();
  syncWishButtons();
  initReveal();
  initTilt();
  const hero = document.getElementById("heroMotion");
  if (hero)
    document.addEventListener("mousemove", (e) => {
      if (innerWidth < 900) return;
      hero.style.transform = `rotateY(${(e.clientX / innerWidth - 0.5) * -8}deg) rotateX(${(e.clientY / innerHeight - 0.5) * 6}deg)`;
    });
});
