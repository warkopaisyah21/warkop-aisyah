<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Warkop Aisyah</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #eeeae2; color: #292321; font-family: Georgia, serif; }
        a { color: inherit; }
        .page { width: min(100% - 28px, 1060px); margin: 0 auto; padding: 22px 0 54px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 0 2px 20px; }
        .brand { display: flex; align-items: center; gap: 10px; font: 700 14px Arial, sans-serif; }
        .brand-mark { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 50%; background: #d94332; color: #fff; font-size: 18px; }
        .back { color: #756d64; font: 12px Arial, sans-serif; text-decoration: none; }
        .back:hover { color: #ad3d30; }
        .page-heading { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin: 12px 2px 22px; }
        .eyebrow { display: block; margin-bottom: 7px; color: #b54435; font: 700 10px Arial, sans-serif; letter-spacing: 1px; }
        h1 { margin: 0; font-size: 34px; line-height: 1.1; }
        .item-count { padding: 8px 11px; border: 1px solid #ded7cb; background: #f8f6f0; color: #66685f; font: 11px Arial, sans-serif; white-space: nowrap; }
        .cart-layout { display: grid; grid-template-columns: minmax(0, 1fr) 300px; align-items: start; gap: 18px; }
        .items-panel, .summary-panel { border: 1px solid #e3ddd2; background: #fffdf9; }
        .items-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 17px 19px; border-bottom: 1px solid #eee9e1; }
        .items-heading h2, .summary-panel h2 { margin: 0; color: #2e4036; font: 20px Georgia, serif; }
        .items-heading span { color: #858078; font: 11px Arial, sans-serif; }
        .cart-item { display: grid; grid-template-columns: 82px minmax(0, 1fr) auto; align-items: center; gap: 15px; padding: 16px 19px; border-bottom: 1px solid #eee9e1; }
        .item-photo { display: grid; width: 82px; height: 82px; place-items: center; overflow: hidden; background: #f1e7d8; color: #795c43; font-size: 36px; }
        .item-photo img { width: 100%; height: 100%; object-fit: cover; }
        .item-info { min-width: 0; }
        .item-info h3 { margin: 0 0 5px; color: #302d28; font-size: 17px; }
        .unit-price { margin: 0; color: #80786e; font: 12px Arial, sans-serif; }
        .line-total { display: block; margin-top: 9px; color: #ad3e31; font: 700 13px Arial, sans-serif; }
        .item-controls { display: grid; justify-items: end; gap: 10px; }

        /* ===== STEPPER (tombol − / jumlah / +) ===== */
        .stepper { display: flex; align-items: center; gap: 0; border: 1px solid #d8d0c4; border-radius: 6px; overflow: hidden; background: white; }
        .stepper-btn {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border: none;
            border-radius: 0;
            background: #f5f0e8;
            color: #3d4f3e;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            transition: background 0.15s;
            min-height: unset;
        }
        .stepper-btn:hover:not(:disabled) { background: #e8e2d6; }
        .stepper-btn:active:not(:disabled) { background: #d8d0c4; }
        .stepper-btn:disabled { opacity: 0.35; cursor: default; }
        .stepper-btn.minus { border-right: 1px solid #e0d9ce; }
        .stepper-btn.plus  { border-left:  1px solid #e0d9ce; }
        .stepper-count {
            min-width: 38px;
            padding: 0 6px;
            color: #292321;
            font: 700 14px Arial, sans-serif;
            text-align: center;
            user-select: none;
        }
        /* Form tersembunyi untuk submit */
        .stepper-form { display: none; }

        .remove-form button { min-height: 26px; padding: 4px 0; border: none; background: transparent; color: #9b5449; font: 12px Arial, sans-serif; font-weight: 400; text-decoration: underline; cursor: pointer; }
        .remove-form button:hover { color: #7a2f24; }

        .summary-panel { position: sticky; top: 18px; padding: 19px; }
        .summary-panel h2 { padding-bottom: 14px; border-bottom: 1px solid #eee9e1; }
        .summary-row { display: flex; justify-content: space-between; gap: 14px; padding: 13px 0; color: #716e66; font: 12px Arial, sans-serif; }
        .summary-total { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin-top: 2px; padding: 15px 0; border-top: 1px solid #e8e2d8; color: #2d3f35; }
        .summary-total span { font: 700 13px Arial, sans-serif; }
        .summary-total strong { color: #b53d30; font: 24px Georgia, serif; white-space: nowrap; }
        .checkout-button { display: flex; align-items: center; justify-content: space-between; width: 100%; margin-top: 8px; padding: 13px 14px; border: none; border-radius: 2px; background: #d94332; color: white; font: 700 12px Arial, sans-serif; text-decoration: none; cursor: pointer; }
        .checkout-button:hover { background: #be3528; }
        .secure-note { margin: 12px 0 0; color: #89847a; font: 10px/1.5 Arial, sans-serif; text-align: center; }
        .continue-link { display: block; margin-top: 17px; color: #6e756c; font: 11px Arial, sans-serif; text-align: center; text-decoration: none; }
        .continue-link:hover { color: #ad3d30; }
        .empty-panel { display: grid; justify-items: center; padding: 54px 20px; border: 1px solid #e3ddd2; background: #fffdf9; text-align: center; }
        .empty-mark { display: grid; width: 58px; height: 58px; place-items: center; margin-bottom: 15px; background: #f4e7dc; color: #a84a3c; font-size: 25px; }
        .empty-panel h2 { margin: 0; color: #2e4036; font: 24px Georgia, serif; }
        .empty-panel p { max-width: 310px; margin: 9px 0 20px; color: #777269; font: 13px/1.6 Arial, sans-serif; }
        .btn-primary { display: inline-block; padding: 11px 18px; border: none; border-radius: 2px; background: #d94332; color: white; font: 700 12px Arial, sans-serif; text-decoration: none; cursor: pointer; }
        .validation { margin: 0 0 14px; padding: 10px 12px; border-left: 3px solid #ba4437; background: #fff0ed; color: #8f2c22; font: 12px Arial, sans-serif; }

        @media (max-width: 760px) {
            .cart-layout { grid-template-columns: minmax(0, 1fr); }
            .summary-panel { position: static; }
        }
        @media (max-width: 480px) {
            .page { width: min(100% - 20px, 1060px); padding-top: 15px; }
            .topbar { padding-bottom: 15px; }
            .page-heading { align-items: center; margin-bottom: 16px; }
            h1 { font-size: 29px; }
            .cart-item { grid-template-columns: 66px minmax(0, 1fr); gap: 11px; padding: 13px; }
            .item-photo { width: 66px; height: 66px; font-size: 29px; }
            .item-info h3 { font-size: 15px; }
            .item-controls { grid-column: 2; display: flex; justify-content: space-between; align-items: center; width: 100%; }
            .items-heading { padding: 14px; }
            .items-heading h2, .summary-panel h2 { font-size: 18px; }
            .summary-panel { padding: 16px; }
        }
    </style>
</head>
<body>
<main class="page">
    <header class="topbar">
        <div class="brand"><span class="brand-mark" aria-hidden="true">♨</span><span>Warkop Aisyah</span></div>
        <a class="back" href="{{ route('menu') }}">← Kembali ke menu</a>
    </header>

    <div class="page-heading">
        <div><span class="eyebrow">PESANANMU</span><h1>Keranjang</h1></div>
        @if ($items->isNotEmpty())
            <span class="item-count">{{ $items->sum('jumlah') }} item</span>
        @endif
    </div>

    @if ($errors->any())
        <div class="validation">{{ $errors->first() }}</div>
    @endif

    @if ($items->isNotEmpty())
        <div class="cart-layout">
            <section class="items-panel" aria-label="Daftar item keranjang">
                <header class="items-heading"><h2>Item pilihan</h2><span>{{ $items->count() }} jenis menu</span></header>

                @foreach ($items as $id => $item)
                    <article class="cart-item">
                        <div class="item-photo">
                            @if ($item['produk']->image_path)
                                <img src="{{ asset('storage/'.$item['produk']->image_path) }}" alt="{{ $item['produk']->name }}">
                            @else
                                <span aria-hidden="true">{{ $item['produk']->emoji }}</span>
                            @endif
                        </div>

                        <div class="item-info">
                            <h3>{{ $item['produk']->name }}@if ($item['temperature']) · {{ $item['temperature'] === 'hot' ? 'Panas' : 'Dingin' }}@endif</h3>
                            <p class="unit-price">Rp{{ number_format($item['price'], 0, ',', '.') }} <span>per item</span></p>
                            <strong class="line-total" id="line-{{ str_replace(':', '-', $id) }}">Rp{{ number_format($item['price'] * $item['jumlah'], 0, ',', '.') }}</strong>
                        </div>

                        <div class="item-controls">
                            {{-- Form tersembunyi untuk submit ke server --}}
                            <form class="stepper-form" id="form-{{ str_replace(':', '-', $id) }}"
                                  action="{{ route('cart.update', $id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="jumlah" id="input-{{ str_replace(':', '-', $id) }}" value="{{ $item['jumlah'] }}">
                            </form>

                            {{-- Stepper UI --}}
                            <div class="stepper"
                                 data-id="{{ str_replace(':', '-', $id) }}"
                                 data-price="{{ $item['price'] }}"
                                 data-qty="{{ $item['jumlah'] }}">
                                <button class="stepper-btn minus" type="button"
                                        aria-label="Kurangi {{ $item['produk']->name }} {{ $item['temperature'] ? ($item['temperature'] === 'hot' ? 'panas' : 'dingin') : '' }}"
                                        {{ $item['jumlah'] <= 1 ? 'disabled' : '' }}>−</button>
                                <span class="stepper-count">{{ $item['jumlah'] }}</span>
                                <button class="stepper-btn plus" type="button"
                                        aria-label="Tambah {{ $item['produk']->name }} {{ $item['temperature'] ? ($item['temperature'] === 'hot' ? 'panas' : 'dingin') : '' }}"
                                        {{ $item['jumlah'] >= 99 ? 'disabled' : '' }}>＋</button>
                            </div>

                            <form class="remove-form" action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Hapus {{ $item['produk']->name }} dari keranjang">Hapus item</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </section>

            <aside class="summary-panel" aria-label="Ringkasan belanja">
                <h2>Ringkasan belanja</h2>
                <div class="summary-row"><span>{{ $items->sum('jumlah') }} item · {{ $items->count() }} jenis menu</span><span>Pesanan</span></div>
                <div class="summary-total"><span>Total pembayaran</span><strong id="grand-total">Rp{{ number_format($total, 0, ',', '.') }}</strong></div>
                <a class="checkout-button" href="{{ route('checkout') }}"><span>Lanjut ke checkout</span><span aria-hidden="true">→</span></a>
                <p class="secure-note">Pembayaran dilakukan di kasir setelah pesanan dikonfirmasi.</p>
                <a class="continue-link" href="{{ route('menu') }}">＋ Tambah menu lainnya</a>
            </aside>
        </div>
    @else
        <section class="empty-panel">
            <span class="empty-mark" aria-hidden="true">🛒</span>
            <h2>Keranjang masih kosong</h2>
            <p>Menu favoritmu menunggu. Yuk, pilih makanan atau minuman untuk memulai pesanan.</p>
            <a class="btn-primary" href="{{ route('menu') }}">Jelajahi menu →</a>
        </section>
    @endif
</main>

<script>
    // Kumpulkan semua data harga per item untuk kalkulasi live
    const prices = {};
    const quantities = {};

    document.querySelectorAll('.stepper').forEach(stepper => {
        const id    = stepper.dataset.id;
        const price = parseInt(stepper.dataset.price, 10);
        let   qty   = parseInt(stepper.dataset.qty, 10);

        prices[id]    = price;
        quantities[id] = qty;

        const minusBtn  = stepper.querySelector('.minus');
        const plusBtn   = stepper.querySelector('.plus');
        const countEl   = stepper.querySelector('.stepper-count');
        const inputEl   = document.getElementById('input-' + id);
        const form      = document.getElementById('form-' + id);
        const lineTotal = document.getElementById('line-' + id);

        // Saat tekan −
        minusBtn.addEventListener('click', () => {
            if (qty <= 1) return;
            qty--;
            update();
        });

        // Saat tekan +
        plusBtn.addEventListener('click', () => {
            if (qty >= 99) return;
            qty++;
            update();
        });

        function update() {
            quantities[id] = qty;

            // Perbarui tampilan angka
            countEl.textContent = qty;

            // Aktif/nonaktifkan tombol batas
            minusBtn.disabled = qty <= 1;
            plusBtn.disabled  = qty >= 99;

            // Perbarui subtotal item
            if (lineTotal) {
                lineTotal.textContent = 'Rp' + qty * price.toLocaleString('id-ID');
            }

            // Perbarui grand total
            recalcTotal();

            // Submit form ke server (debounce 400ms agar tidak spam)
            inputEl.value = qty;
            clearTimeout(stepper._timer);
            stepper._timer = setTimeout(() => form.submit(), 400);
        }
    });

    function recalcTotal() {
        let total = 0;
        for (const id in quantities) {
            total += quantities[id] * prices[id];
        }
        const grandEl = document.getElementById('grand-total');
        if (grandEl) {
            grandEl.textContent = 'Rp' + total.toLocaleString('id-ID');
        }
    }
</script>
</body>
</html>
