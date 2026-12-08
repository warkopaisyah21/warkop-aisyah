<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Warkop Aisyah</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eee9e1; color: #292321; font-family: Georgia, serif; }
        .app { max-width: 560px; min-height: 100vh; margin: auto; padding: 20px 22px 100px; background: #fffdf9; box-shadow: 0 0 48px #34291d0d; }
        .header, .brand, .section-title, .product-bottom { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .brand { justify-content: flex-start; font: 700 14px Arial, sans-serif; }
        .logo { display: grid; width: 38px; aspect-ratio: 1; place-items: center; border-radius: 50%; background: #d94332; color: white; font-size: 19px; }
        a { color: inherit; }
        .header-links { display: flex; align-items: center; gap: 14px; }
        .staff-link, .cart { color: #b73c2d; font: 700 12px Arial, sans-serif; text-decoration: none; }
        .cart-toast { position: fixed; z-index: 20; top: 72px; right: max(12px, calc((100vw - 560px) / 2 + 12px)); display: grid; grid-template-columns: 54px minmax(0, 1fr) auto 28px; align-items: center; gap: 10px; width: min(390px, calc(100vw - 24px)); padding: 11px; border: 1px solid #e4ddd2; border-left: 3px solid #397b56; border-radius: 10px; background: #fffdf9; box-shadow: 0 10px 30px #29232124; animation: toast-in .22s ease-out both; font-family: Arial, sans-serif; }
        .cart-toast[hidden] { display: none; }
        .cart-toast-image { display: grid; width: 54px; height: 54px; place-items: center; overflow: hidden; background: #f0e4d4; font-size: 30px; }
        .cart-toast-image img { width: 100%; height: 100%; object-fit: cover; }
        .cart-toast-copy { min-width: 0; }
        .cart-toast-copy strong, .cart-toast-copy span { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .cart-toast-copy strong { color: #34473c; font-size: 12px; }
        .cart-toast-copy span { margin-top: 4px; color: #77766e; font-size: 11px; }
        .cart-toast-link { color: #b73c2d; font-size: 11px; font-weight: 700; text-decoration: none; white-space: nowrap; }
        .cart-toast-link:hover { text-decoration: underline; }
        .cart-toast-close { width: 28px; height: 28px; padding: 0; border: 0; background: transparent; color: #77766e; font-size: 18px; cursor: pointer; }
        .cart-toast.is-leaving { opacity: 0; transform: translateY(-7px); transition: opacity .2s ease, transform .2s ease; }
        @keyframes toast-in { from { opacity: 0; transform: translateY(-7px); } to { opacity: 1; transform: translateY(0); } }
        .intro { margin: 26px 0 24px; padding: 22px 20px; border: 1px solid #efe5d8; border-radius: 14px; background: linear-gradient(135deg, #fbf3e8, #fffaf3 68%, #f8eee3); }
        .intro small { display: inline-block; padding: 6px 9px; border-radius: 999px; background: #f3e4d7; color: #a84233; font: 700 10px Arial, sans-serif; letter-spacing: 1px; }
        h1 { margin: 12px 0 9px; color: #302820; font-size: 34px; line-height: 1.05; }
        .intro p { max-width: 360px; margin: 0; color: #746b61; font: 14px/1.6 Arial, sans-serif; }
        .notice { margin: 14px 0; padding: 12px 14px; border-left: 3px solid #397b56; background: #eaf3eb; color: #28573b; font: 13px Arial, sans-serif; }
        .notice.error { border-color: #bd4033; background: #fff0ed; color: #8f2c22; }
        .search { display: block; }
        .search input { width: 100%; padding: 13px 15px; border: 1px solid #e0d7ca; border-radius: 9px; background: #fff; font-size: 14px; box-shadow: 0 2px 8px #34291d08; }
        .search input:focus { outline: 2px solid #d8a18e; outline-offset: 1px; border-color: #bd6b58; }
        .categories { display: flex; gap: 8px; overflow-x: auto; padding: 14px 0 7px; scrollbar-width: thin; }
        .category { padding: 9px 14px; border: 1px solid #e0d7ca; border-radius: 999px; background: #fff; color: #62594f; font: 12px Arial, sans-serif; white-space: nowrap; cursor: pointer; transition: background .16s, color .16s, border-color .16s; }
        .category:hover { border-color: #bda894; }
        .category.active { border-color: #304a3a; background: #304a3a; color: white; }
        .section-title { margin: 24px 0 13px; }
        .section-title h2 { margin: 0; color: #302820; font-size: 21px; }
        .section-title span { color: #81776b; font: 11px Arial, sans-serif; }
        .products { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: stretch; gap: 15px; }
        .product { display: flex; min-width: 0; flex-direction: column; overflow: hidden; border: 1px solid #e8dfd3; border-radius: 12px; background: white; box-shadow: 0 3px 12px #34291d0a; transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
        .product[hidden] { display: none; }
        .product:hover { transform: translateY(-2px); border-color: #d6c6b3; box-shadow: 0 8px 20px #34291d12; }
        .product-image { display: grid; height: 132px; flex: 0 0 auto; place-items: center; overflow: hidden; background: linear-gradient(145deg, #f7eddf, #efe0ce); color: #705742; font-size: 48px; }
        .product-image img { width: 100%; height: 100%; object-fit: cover; }
        .product-info { display: flex; min-height: 190px; flex: 1; flex-direction: column; padding: 13px; }
        .product-info h3 { margin: 0 0 6px; color: #302820; font-size: 16px; line-height: 1.25; }
        .product-info p { display: -webkit-box; min-height: 32px; margin: 0 0 10px; overflow: hidden; color: #81776b; font: 12px/1.45 Arial, sans-serif; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .temperature-select { width: 100%; margin: 0 0 10px; padding: 9px 10px; border: 1px solid #e0d7ca; border-radius: 7px; background: #faf7f1; color: #564e45; font: 12px Arial, sans-serif; }
        .temperature-select:focus { outline: 2px solid #d8a18e; outline-offset: 1px; }
        .product-bottom { align-items: center; margin-top: auto; padding-top: 3px; }
        .price { color: #a93c30; font: 700 13px Arial, sans-serif; }
        .add { display: grid; width: 38px; aspect-ratio: 1; place-items: center; border: 0; border-radius: 9px; background: #c94937; color: white; font-size: 21px; cursor: pointer; box-shadow: 0 3px 8px #c9493733; transition: background .16s, transform .16s; }
        .add:hover { transform: translateY(-1px); background: #ad3d2e; }
        .add:disabled { opacity: .6; cursor: wait; }
        [data-cart-form] { display: flex; width: 100%; flex: 1; flex-direction: column; margin: 0; }
        .empty { grid-column: 1 / -1; padding: 30px 10px; color: #746b61; text-align: center; font: 14px Arial, sans-serif; }
        .bottom-nav { position: fixed; right: 0; bottom: 0; left: 0; display: flex; justify-content: center; gap: clamp(25px, 10vw, 60px); padding: 12px 8px max(12px, env(safe-area-inset-bottom)); border-top: 1px solid #e7e0d6; background: #fffdf9; }
        .nav-item { min-width: 45px; color: #81776b; font: 11px Arial, sans-serif; text-align: center; text-decoration: none; }
        .nav-item span { display: block; margin-bottom: 4px; font-size: 18px; }
        .nav-item.active { color: #b73c2d; font-weight: 700; }
        @media (prefers-reduced-motion: reduce) { .cart-toast { animation: none; } }
        @media (max-width: 390px) {
            .app { padding-right: 15px; padding-left: 15px; }
            .intro { padding: 19px 16px; }
            .products { grid-template-columns: 1fr; gap: 12px; }
            .product { display: grid; grid-template-columns: 96px minmax(0, 1fr); align-items: stretch; }
            .product-image { height: 100%; min-height: 150px; font-size: 39px; }
            .product-info { min-height: 0; padding: 12px; }
        }
    </style>
</head>
<body>
<main class="app">
    <header class="header">
        <div class="brand"><div class="logo">♨</div><span>Warkop Aisyah</span></div>
        <div class="header-links"><a class="staff-link" href="{{ route('login') }}">Staf</a><a class="cart" href="{{ route('cart.index') }}">Keranjang →</a></div>
    </header>

    <aside class="cart-toast" id="cartToast" role="status" aria-live="polite" @if (!session('cart_added')) hidden @endif>
        <div class="cart-toast-image">
            @if (session('cart_added.image_path'))
                <img src="{{ asset('storage/'.session('cart_added.image_path')) }}" alt="">
            @else
                <span aria-hidden="true">{{ session('cart_added.emoji', '☕') }}</span>
            @endif
        </div>
        <div class="cart-toast-copy">
            <strong>{{ session('cart_added.name', '') }}{{ session('cart_added.name') ? ' masuk keranjang' : '' }}</strong>
            <span>{{ session('cart_added.quantity') ? 'Jumlah sekarang: '.session('cart_added.quantity') : '' }}</span>
        </div>
        <a class="cart-toast-link" href="{{ route('cart.index') }}">Keranjang →</a>
        <button class="cart-toast-close" type="button" aria-label="Tutup pemberitahuan" onclick="this.closest('.cart-toast').hidden = true">×</button>
    </aside>

    <section class="intro">
        <small>MENU HARI INI</small>
        <h1>Temukan yang<br>kamu suka.</h1>
        <p>Pesan kopi, minuman, dan makanan favoritmu langsung dari meja.</p>
    </section>

    @if (session('success')) <div class="notice">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="notice error">{{ session('error') }}</div> @endif
    @if (session('table_scanned')) <div class="notice">Meja {{ session('table_number') }} dipilih. Pesananmu akan dikirim ke meja ini.</div> @endif

    <label class="search"><input id="searchInput" type="search" placeholder="Cari menu..." aria-label="Cari menu" oninput="applyFilters()"></label>
    <div class="categories">
        <button type="button" class="category active" onclick="setCategory('Semua', this)">Semua</button>
        @foreach ($categories as $category)
            <button type="button" class="category" onclick="setCategory(@js($category), this)">{{ $category }}</button>
        @endforeach
    </div>

    <div class="section-title"><h2>Menu pilihan</h2><span>{{ $products->count() }} tersedia</span></div>
    <section class="products" id="products">
        @forelse ($products as $product)
            <article class="product" data-name="{{ strtolower($product->name) }}" data-category="{{ $product->category }}" data-hot-price="{{ $product->price }}" data-cold-price="{{ $product->cold_price ?? $product->price }}">
                <div class="product-image">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <span aria-hidden="true">{{ $product->emoji }}</span>
                    @endif
                </div>
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <form action="{{ route('cart.add', $product) }}" method="POST" data-cart-form>
                        @csrf
                        @if ($product->category === 'Minuman')
                            <select class="temperature-select" name="temperature" aria-label="Pilih suhu {{ $product->name }}">
                                <option value="hot">Panas · Rp{{ number_format($product->price, 0, ',', '.') }}</option>
                                <option value="cold">Dingin · Rp{{ number_format($product->cold_price ?? $product->price, 0, ',', '.') }}</option>
                            </select>
                        @endif
                        <div class="product-bottom">
                            <span class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            <button class="add" type="submit" aria-label="Tambah {{ $product->name }}">+</button>
                        </div>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty">Menu sedang disiapkan. Silakan kembali sebentar lagi.</div>
        @endforelse
        <div class="empty" id="noResults" hidden>Menu tidak ditemukan. Coba kata kunci lain.</div>
    </section>
</main>
<nav class="bottom-nav" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" class="nav-item"><span>⌂</span>Beranda</a>
    <a href="{{ route('menu') }}" class="nav-item active"><span>☷</span>Menu</a>
    <a href="{{ route('cart.index') }}" class="nav-item"><span>🛒</span>Keranjang</a>
    <a href="{{ route('orders.status') }}" class="nav-item"><span>◷</span>Status</a>
</nav>
<script>
    const cartToast = document.getElementById('cartToast');
    let toastTimer;
    if (!cartToast.hidden) {
        toastTimer = window.setTimeout(() => { cartToast.hidden = true; }, 3000);
    }

    function showCartToast(message, isError) {
        const copy = cartToast.querySelector('.cart-toast-copy');
        copy.innerHTML = '';
        const title = document.createElement('strong');
        title.textContent = message.title;
        const detail = document.createElement('span');
        detail.textContent = message.detail;
        copy.append(title, detail);
        cartToast.querySelector('.cart-toast-image').innerHTML = '<span aria-hidden="true">☕</span>';
        cartToast.style.borderLeftColor = isError ? '#bd4033' : '#397b56';
        cartToast.setAttribute('role', isError ? 'alert' : 'status');
        cartToast.hidden = false;
        cartToast.classList.remove('is-leaving');
        clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            cartToast.classList.add('is-leaving');
            window.setTimeout(() => { cartToast.hidden = true; }, 220);
        }, 3000);
    }

    document.querySelectorAll('[data-cart-form]').forEach(form => {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const button = form.querySelector('.add');
            button.disabled = true;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form)
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Menu gagal ditambahkan. Coba lagi.');
                const temperature = result.temperature ? ` (${result.temperature === 'hot' ? 'Panas' : 'Dingin'})` : '';
                showCartToast({
                    title: `${result.name}${temperature} masuk keranjang`,
                    detail: `Jumlah sekarang: ${result.quantity}`
                }, false);
            } catch (error) {
                showCartToast({ title: 'Belum berhasil menambahkan menu', detail: error.message }, true);
            } finally {
                button.disabled = false;
            }
        });
    });

    document.querySelectorAll('.temperature-select').forEach(select => {
        select.addEventListener('change', () => {
            const product = select.closest('.product');
            const price = select.value === 'cold' ? product.dataset.coldPrice : product.dataset.hotPrice;
            product.querySelector('.price').textContent = 'Rp' + Number(price).toLocaleString('id-ID');
        });
    });

    let selectedCategory = 'Semua';

    function setCategory(category, button) {
        selectedCategory = category;
        document.querySelectorAll('.category').forEach(item => item.classList.remove('active'));
        button.classList.add('active');
        applyFilters();
    }

    function applyFilters() {
        const keyword = document.getElementById('searchInput').value.trim().toLowerCase();
        let visibleCount = 0;
        document.querySelectorAll('.product').forEach(product => {
            const visible = product.dataset.name.includes(keyword) &&
                (selectedCategory === 'Semua' || product.dataset.category === selectedCategory);
            product.hidden = !visible;
            if (visible) visibleCount++;
        });
        document.getElementById('noResults').hidden = visibleCount > 0;
    }
</script>
</body>
</html>