/* iTrust Mobile - static frontend. Cart and orders live in the browser (localStorage). */
const CART_KEY = 'itrust_cart';
const ORDERS_KEY = 'itrust_orders';
const ADVANCE = 10000;

const fmt = (n) => 'LKR ' + Number(n).toLocaleString('en-US', { maximumFractionDigits: 0 });
const read = (k) => { try { return JSON.parse(localStorage.getItem(k) || '[]'); } catch { return []; } };
const write = (k, v) => localStorage.setItem(k, JSON.stringify(v));
const phoneById = (id) => (window.PHONES || []).find((p) => p.id === Number(id));
const cartPhones = () => read(CART_KEY).map(phoneById).filter(Boolean);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const img = (p) => '/storage/' + p.image;

function toast(msg, error = false) {
    document.getElementById('flash')?.remove();
    const el = document.createElement('div');
    el.id = 'flash';
    el.className = 'fixed z-50 top-20 right-5 toast';
    el.innerHTML = `<div class="px-5 py-3 text-sm font-semibold text-white rounded-xl shadow-2xl ${error ? 'bg-red-600' : 'bg-green-600'}">${esc(msg)}</div>`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 4000);
}

function updateBadge() {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    const n = read(CART_KEY).length;
    badge.textContent = n;
    badge.classList.toggle('hidden', n === 0);
}

/* ---- Add to cart buttons ---- */
document.addEventListener('click', (e) => {
    const add = e.target.closest('[data-add]');
    if (add) {
        const id = Number(add.dataset.add);
        const items = read(CART_KEY);
        const p = phoneById(id);
        if (!items.includes(id)) { items.push(id); write(CART_KEY, items); }
        updateBadge();
        toast((p ? p.name : 'Item') + ' added to cart!');
    }
    const rem = e.target.closest('[data-remove]');
    if (rem) {
        write(CART_KEY, read(CART_KEY).filter((i) => i !== Number(rem.dataset.remove)));
        updateBadge();
        renderCart();
        toast('Item removed from cart.');
    }
});

/* ---- Cart page ---- */
function renderCart() {
    const root = document.getElementById('cart-root');
    if (!root) return;
    const items = cartPhones();
    if (!items.length) {
        root.innerHTML = `<div class="py-24 text-center surface rounded-2xl">
            <div class="text-5xl">🛒</div>
            <p class="mt-4 text-xl font-semibold">Your cart is empty</p>
            <p class="mt-1 text-gray-400">Find something you love.</p>
            <a href="/product" class="mt-6 btn btn-light">Browse products</a></div>`;
        return;
    }
    const total = items.reduce((s, p) => s + Number(p.price), 0);
    root.innerHTML = `<div class="grid gap-8 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">${items.map((p) => `
            <div class="flex flex-wrap items-center gap-4 p-4 sm:flex-nowrap sm:gap-5 surface rounded-2xl">
                <img src="${img(p)}" alt="${esc(p.name)}" class="object-contain w-24 h-24 p-2 rounded-xl bg-white/5">
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold break-words">${esc(p.name)}</h3>
                    <p class="text-sm text-gray-400">${esc(String(p.storage).toUpperCase())} &middot; <span class="capitalize">${esc(p.color)}</span></p>
                    <p class="mt-1 text-sm text-gray-400">Qty 1</p>
                </div>
                <div class="flex items-center justify-between w-full pt-3 border-t sm:block sm:w-auto sm:pt-0 sm:border-0 sm:text-right border-white/10">
                    <div class="font-extrabold">${fmt(p.price)}</div>
                    <button data-remove="${p.id}" class="text-sm text-red-400 hover:text-red-300 sm:mt-2">Remove</button>
                </div>
            </div>`).join('')}
        </div>
        <aside class="p-6 h-fit surface rounded-2xl">
            <h2 class="mb-5 text-lg font-bold">Order summary</h2>
            <div class="flex justify-between text-sm text-gray-300"><span>Subtotal</span><span>${fmt(total)}</span></div>
            <div class="flex justify-between pt-4 mt-4 text-lg font-extrabold border-t border-white/10"><span>Total</span><span>${fmt(total)}</span></div>
            <div class="p-4 mt-5 text-sm text-yellow-200 border rounded-xl bg-yellow-500/10 border-yellow-500/20">
                Pay a <strong>LKR 10,000</strong> advance to reserve. Inspect the phone in store &mdash; not happy? Full refund.
            </div>
            <a href="/checkout" class="w-full mt-5 btn btn-green">Proceed to checkout</a>
            <a href="/product" class="block mt-3 text-sm text-center text-gray-400 hover:text-white">Continue shopping</a>
        </aside></div>`;
}

/* ---- Checkout page ---- */
function renderCheckout() {
    const sum = document.getElementById('co-summary');
    if (!sum) return;
    const items = cartPhones();
    if (!items.length) { location.replace('/cart'); return; }
    const total = items.reduce((s, p) => s + Number(p.price), 0);
    const advance = Math.min(ADVANCE, total);
    sum.innerHTML = `<h2 class="mb-5 text-lg font-bold">Your order</h2>
        <ul class="space-y-3 text-sm">${items.map((p) => `<li class="flex justify-between gap-4"><span class="text-gray-300">${esc(p.name)} &times; 1</span><span class="font-semibold">${fmt(p.price)}</span></li>`).join('')}</ul>
        <div class="mt-5 space-y-2 text-sm border-t border-white/10 pt-5">
            <div class="flex justify-between text-lg font-extrabold"><span>Total</span><span>${fmt(total)}</span></div>
            <div class="flex justify-between text-yellow-400"><span>Advance due now</span><span>${fmt(advance)}</span></div>
            <div class="flex justify-between text-gray-400"><span>Balance at store</span><span>${fmt(total - advance)}</span></div>
        </div>
        <p class="mt-5 text-xs leading-relaxed text-gray-400">Pay the advance to reserve your phone. Visit the store to inspect it and collect your bill. If you are not happy, you get your money back.</p>`;

    document.getElementById('checkout-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const f = new FormData(e.target);
        const orders = read(ORDERS_KEY);
        const id = (orders[0]?.id || 0) + 1;
        orders.unshift({
            id,
            name: f.get('name'), email: f.get('email'), phone: f.get('phone'), address: f.get('address'),
            code: 'ITM-' + Math.floor(100000 + Math.random() * 900000),
            date: new Date().toISOString(),
            status: 'pending',
            total,
            items: items.map((p) => ({ name: p.name, price: Number(p.price) })),
        });
        write(ORDERS_KEY, orders);
        write(CART_KEY, []);
        sessionStorage.setItem('flash', 'Order placed successfully!');
        location.href = '/orders';
    });
}

/* ---- Orders page ---- */
function renderOrders() {
    const root = document.getElementById('orders-root');
    if (!root) return;
    const orders = read(ORDERS_KEY);
    if (!orders.length) {
        root.innerHTML = `<div class="py-24 text-center surface rounded-2xl"><div class="text-5xl">📦</div>
            <p class="mt-4 text-xl font-semibold">No orders yet</p>
            <a href="/product" class="mt-6 btn btn-light">Start shopping</a></div>`;
        return;
    }
    root.innerHTML = orders.map((o) => `
        <div class="p-6 mb-5 surface rounded-2xl">
            <div class="flex flex-wrap items-start justify-between gap-3 pb-4 mb-4 border-b border-white/10">
                <div>
                    <div class="text-lg font-bold">Order #${o.id}</div>
                    <div class="text-sm text-gray-400">${new Date(o.date).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' })}</div>
                    <div class="mt-1 text-sm text-gray-400">Verification code: <span class="font-mono font-semibold text-white">${esc(o.code)}</span></div>
                </div>
                <span class="px-3 py-1 text-xs font-semibold border rounded-full bg-yellow-500/15 text-yellow-400 border-yellow-500/30">Pending</span>
            </div>
            <ul class="space-y-2 text-sm">${o.items.map((i) => `<li class="flex justify-between"><span class="text-gray-300">${esc(i.name)} &times; 1</span><span>${fmt(i.price)}</span></li>`).join('')}</ul>
            <div class="flex justify-between pt-4 mt-4 font-extrabold border-t border-white/10"><span>Total</span><span>${fmt(o.total)}</span></div>
        </div>`).join('');
}

/* ---- Contact form (demo) ---- */
document.querySelectorAll('form[data-contact]').forEach((f) => f.addEventListener('submit', (e) => {
    e.preventDefault();
    f.reset();
    toast('Thanks! Your message has been sent.');
}));

updateBadge();
renderCart();
renderCheckout();
renderOrders();
const flash = sessionStorage.getItem('flash');
if (flash) { sessionStorage.removeItem('flash'); toast(flash); }
