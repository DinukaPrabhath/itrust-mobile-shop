"""
Builds a backend-free static copy of the shop into ../frontend

Run the Laravel app locally first (php artisan serve --port=8000), then:
    python frontend-build/build.py

The pages are rendered from the running app; cart/checkout/orders are replaced
by JavaScript versions (frontend-build/app.js) that use the browser's localStorage.
"""
import json
import re
import shutil
import subprocess
import sys
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "frontend"
BASE = "http://127.0.0.1:8000"


def fetch(path):
    with urllib.request.urlopen(BASE + path) as r:
        return r.read().decode("utf-8")


def phones():
    code = "echo json_encode(App\\Models\\Phone::orderBy('id')->get(['id','name','price','image','storage','color','description']));"
    out = subprocess.run(["php", "artisan", "tinker", "--execute=" + code], cwd=ROOT, capture_output=True, text=True, check=True).stdout
    data = json.loads(out[out.index("["):])
    for p in data:
        p["price"] = float(p["price"])
    return data


def clean(html):
    # absolute -> root-relative links
    html = html.replace('href="' + BASE + '"', 'href="/"')
    html = html.replace(BASE, "")
    # remove login / sign up (there is no backend)
    html = re.sub(r'<a [^>]*href="/(?:login|register)"[^>]*>.*?</a>', "", html, flags=re.S)
    # add-to-cart forms -> JS buttons
    html = re.sub(
        r'<form action="/cart/add/(\d+)"[^>]*>.*?</form>',
        r'<button type="button" data-add="\1" class="btn btn-light !py-2 !px-4 text-sm">Add to cart</button>',
        html, flags=re.S)
    # cart badge
    html = re.sub(
        r'(aria-label="Cart">.*?</svg>)',
        r'\1<span id="cart-badge" class="hidden absolute top-0 right-0 flex items-center justify-center w-5 h-5 text-[11px] font-bold text-black bg-white rounded-full">0</span>',
        html, count=1, flags=re.S)
    # "My Orders" link next to Contact (desktop + mobile menu)
    def orders_link(m):
        s = m.group(0).replace("/contact", "/orders").replace("Contact", "My Orders")
        s = s.replace(" active", "").replace("text-white", "text-gray-300")
        return m.group(0) + s
    html = re.sub(r'<li><a[^>]*?/contact"[^>]*>Contact</a></li>', orders_link, html)
    # contact form -> demo
    html = re.sub(r'<form method="POST" action="/contact"', '<form data-contact', html)
    html = re.sub(r'<input type="hidden" name="_token"[^>]*>', "", html)
    # scripts: app.js at the end of body
    html = html.replace("</body>", '<script src="/phones.js"></script>\n<script src="/app.js"></script>\n</body>')
    return html


def set_main(shell, title, main_html):
    html = re.sub(r"<title>.*?</title>", f"<title>{title} - iTrust Mobile</title>", shell, flags=re.S)
    html = html.replace("nav-link active", "nav-link")  # shell page's highlight does not apply here
    return re.sub(r"(<main[^>]*>).*?(</main>)", lambda m: m.group(1) + main_html + m.group(2), html, flags=re.S)


FIELD = 'class="field"'
CART_MAIN = '''<div class="px-5 py-12 mx-auto max-w-5xl"><h1 class="mb-8 text-4xl font-extrabold tracking-tight">Your Cart</h1><div id="cart-root"></div></div>'''
ORDERS_MAIN = '''<div class="px-5 py-12 mx-auto max-w-4xl"><h1 class="mb-2 text-4xl font-extrabold tracking-tight">My Orders</h1>
<p class="mb-8 text-sm text-gray-500">Orders are saved in this browser (demo, no account needed).</p><div id="orders-root"></div></div>'''
CHECKOUT_MAIN = f'''<div class="px-5 py-12 mx-auto max-w-6xl"><h1 class="mb-8 text-4xl font-extrabold tracking-tight">Checkout</h1>
<div class="grid gap-8 lg:grid-cols-5">
<aside id="co-summary" class="p-6 lg:col-span-2 h-fit surface rounded-2xl"></aside>
<form id="checkout-form" class="p-6 space-y-5 lg:col-span-3 surface rounded-2xl">
<h2 class="text-lg font-bold">Billing details</h2>
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="block mb-1.5 text-sm text-gray-300">Full name</label><input type="text" name="name" required {FIELD}></div>
<div><label class="block mb-1.5 text-sm text-gray-300">Email</label><input type="email" name="email" required {FIELD}></div>
</div>
<div><label class="block mb-1.5 text-sm text-gray-300">Phone</label><input type="text" name="phone" required placeholder="07X XXX XXXX" {FIELD}></div>
<div><label class="block mb-1.5 text-sm text-gray-300">Address</label><textarea name="address" rows="3" required {FIELD}></textarea></div>
<p class="text-xs text-gray-500">Demo checkout: no payment is taken and nothing is sent to a server.</p>
<button type="submit" class="w-full btn btn-green !py-3.5 text-base">Reserve my phone</button>
</form></div></div>'''


def main():
    try:
        urllib.request.urlopen(BASE + "/up")
    except Exception:
        sys.exit("Start the app first:  php artisan serve --port=8000")

    if OUT.exists():
        shutil.rmtree(OUT)
    OUT.mkdir()

    data = phones()
    (OUT / "phones.js").write_text("window.PHONES = " + json.dumps(data) + ";\n", encoding="utf-8")
    shutil.copy(ROOT / "frontend-build" / "app.js", OUT / "app.js")

    # pages rendered straight from the app
    pages = {"index.html": "/", "product.html": "/product", "about.html": "/about", "contact.html": "/contact"}
    rendered = {name: clean(fetch(path)) for name, path in pages.items()}
    for name, html in rendered.items():
        (OUT / name).write_text(html, encoding="utf-8")

    shell = rendered["about.html"]
    (OUT / "cart.html").write_text(set_main(shell, "Your Cart", CART_MAIN), encoding="utf-8")
    (OUT / "checkout.html").write_text(set_main(shell, "Checkout", CHECKOUT_MAIN), encoding="utf-8")
    (OUT / "orders.html").write_text(set_main(shell, "My Orders", ORDERS_MAIN), encoding="utf-8")
    (OUT / "404.html").write_text(set_main(shell, "Not found", '<div class="py-32 text-center"><h1 class="text-5xl font-extrabold">404</h1><p class="mt-3 text-gray-400">Page not found.</p><a href="/" class="mt-6 btn btn-light">Go home</a></div>'), encoding="utf-8")

    # assets
    shutil.copytree(ROOT / "public" / "images", OUT / "images")
    (OUT / "videos").mkdir()
    for v in ("phone.mp4", "14intro2.mp4"):
        shutil.copy(ROOT / "public" / "videos" / v, OUT / "videos" / v)
    shutil.copy(ROOT / "public" / "favicon.ico", OUT / "favicon.ico")
    (OUT / "storage" / "phones").mkdir(parents=True)
    for p in data:
        shutil.copy(ROOT / "storage" / "app" / "public" / p["image"], OUT / "storage" / p["image"])

    (OUT / "vercel.json").write_text(json.dumps({"cleanUrls": True}, indent=2) + "\n", encoding="utf-8")
    print("Built", OUT, "with", len(data), "phones")


if __name__ == "__main__":
    main()
