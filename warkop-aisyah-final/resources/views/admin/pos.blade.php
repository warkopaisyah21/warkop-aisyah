@extends('layouts.admin')

@section('title', 'Kasir')
@section('heading', 'Transaksi kasir')

@section('content')

<div class="pos-wrap">
    <form action="{{ route('admin.pos.store') }}" method="POST" id="posForm" class="pos-form">
        @csrf

        {{-- ══════════ KIRI: DAFTAR MENU ══════════ --}}
        <div class="menu-col">
            <div class="menu-header">
                <h2>Pilih Menu</h2>
                <label class="search-box" for="menuSearch">
                    <svg width="14" height="14" viewBox="0 0 20 20" fill="none">
                        <circle cx="8.5" cy="8.5" r="5.5" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M13 13l3.5 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <input id="menuSearch" type="search" placeholder="Cari menu...">
                </label>
            </div>

            <div class="menu-toolbar">
                <div class="category-filters" role="group" aria-label="Filter kategori menu">
                    <button class="category-filter is-active" type="button" data-category="Semua" aria-pressed="true">
                        Semua <span>{{ $products->count() }}</span>
                    </button>
                    <button class="category-filter" type="button" data-category="Makanan" aria-pressed="false">
                        Makanan <span>{{ $products->where('category', 'Makanan')->count() }}</span>
                    </button>
                    <button class="category-filter" type="button" data-category="Minuman" aria-pressed="false">
                        Minuman <span>{{ $products->where('category', 'Minuman')->count() }}</span>
                    </button>
                </div>
                <span class="menu-result-count" id="menuResultCount" aria-live="polite">{{ $products->count() }} menu</span>
            </div>

            <div class="menu-grid" id="menuGrid">
                @forelse ($products as $product)
                    <div class="menu-card"
                         data-id="{{ $product->id }}"
                         data-name="{{ strtolower($product->name) }}"
                         data-category="{{ $product->category }}"
                         data-price="{{ $product->price }}"
                         data-cold-price="{{ $product->cold_price ?? $product->price }}">

                        <input type="hidden"
                               name="items[{{ $product->id }}][quantity]"
                               id="qty-{{ $product->id }}" value="0">
                        <div class="menu-card-top" tabindex="0" role="button"
                             aria-label="Tambah {{ $product->name }}">
                            <div class="menu-thumb">
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="">
                                @else
                                    <span>{{ $product->emoji }}</span>
                                @endif
                            </div>
                            <div class="menu-meta">
                                <span class="menu-badge">{{ $product->category }}</span>
                                <strong class="menu-name">{{ $product->name }}</strong>
                                <span class="menu-price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @if ($product->category === 'Minuman')
                            <div class="temperature-control" role="group" aria-label="Pilih suhu {{ $product->name }}">
                                <span class="temperature-label">Pilih suhu</span>
                                <div class="temperature-options">
                                    <button class="temperature-option is-selected" type="button" data-temperature="hot" aria-pressed="true">
                                        <span>Panas</span>
                                        <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
                                    </button>
                                    <button class="temperature-option" type="button" data-temperature="cold" aria-pressed="false">
                                        <span>Dingin</span>
                                        <strong>Rp{{ number_format($product->cold_price ?? $product->price, 0, ',', '.') }}</strong>
                                    </button>
                                </div>
                                <input class="temperature-value" type="hidden" name="items[{{ $product->id }}][temperature]" value="hot">
                            </div>
                        @endif

                        <div class="stepper" data-id="{{ $product->id }}" data-price="{{ $product->price }}">
                            <button class="st-btn st-minus" type="button" disabled
                                    aria-label="Kurangi">−</button>
                            <output class="st-val" aria-live="polite">0</output>
                            <button class="st-btn st-plus" type="button"
                                    aria-label="Tambah">+</button>
                        </div>
                    </div>
                @empty
                    <p class="empty-menu">Belum ada menu tersedia.</p>
                @endforelse
                <p class="empty-menu" id="noMenuResults" hidden>Menu tidak ditemukan. Coba kategori atau kata kunci lain.</p>
            </div>
        </div>

        {{-- ══════════ KANAN: ORDER PANEL ══════════ --}}
        <aside class="order-col">

            {{-- Judul --}}
            <div class="oc-header">
                <div class="oc-title">
                    <span class="oc-icon">🧾</span>
                    <span>Pesanan</span>
                </div>
                <span class="oc-badge" id="ocBadge">0 item</span>
            </div>

            {{-- Daftar item (scrollable) --}}
            <div class="oc-items" id="ocItems">
                <div class="oc-empty" id="ocEmpty">
                    <span>🛒</span>
                    <p>Belum ada menu dipilih</p>
                </div>
                <div id="ocRows"></div>
            </div>

            {{-- Total --}}
            <div class="oc-total">
                <span>Total</span>
                <strong id="ocTotal">Rp0</strong>
            </div>

            {{-- Form fields --}}
            <div class="oc-form">

                {{-- Nama --}}
                <div class="oc-field">
                    <label for="customer_name">Nama Pelanggan</label>
                    <input id="customer_name" name="customer_name"
                           value="{{ old('customer_name') }}"
                           placeholder="Opsional" maxlength="100">
                </div>

                {{-- Meja --}}
                <div class="oc-field">
                    <label>Nomor Meja</label>
                    <input type="hidden" name="table_number" id="table_number" value="{{ old('table_number','') }}">
                    <div class="table-grid">
                        <button type="button" class="tbtn tbtn-go" data-table="">
                            🥡 Bawa pulang
                        </button>
                        @foreach(range(1,12) as $n)
                            @php $tv = str_pad($n, 2, '0', STR_PAD_LEFT) @endphp
                            <button type="button" class="tbtn" data-table="{{ $tv }}"
                                {{ old('table_number') === $tv ? 'data-init=1' : '' }}>
                                {{ $n }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Metode & Status --}}
                <div class="oc-row2">
                    <div class="oc-field">
                        <label for="payment_method">Metode Bayar</label>
                        <select id="payment_method" name="payment_method">
                            <option value="cash">💵 Tunai</option>
                            <option value="qris">📱 QRIS</option>
                        </select>
                    </div>
                    <div class="oc-field">
                        <label for="payment_status">Status Bayar</label>
                        <select id="payment_status" name="payment_status">
                            <option value="paid">✅ Sudah dibayar</option>
                            <option value="unpaid">⏳ Belum dibayar</option>
                        </select>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="oc-field">
                    <label for="notes">Catatan</label>
                    <input id="notes" name="notes" value="{{ old('notes') }}"
                           placeholder="Permintaan khusus, alergi, dll." maxlength="500">
                </div>
            </div>

            {{-- Tombol simpan --}}
            <div class="oc-submit">
                <button type="submit" class="btn-save">
                    <span>✓ Simpan Transaksi</span>
                    <span class="btn-total" id="btnTotal">Rp0</span>
                </button>
            </div>

        </aside>
    </form>
</div>

<style>
/* ─── Reset & base ─── */
*, *::before, *::after { box-sizing: border-box; }

/* ─── Wrapper dua kolom ─── */
.pos-wrap {
    display: flex;
    gap: 0;
    height: calc(100vh - 96px);   /* full viewport minus topbar */
    min-height: 500px;
    overflow: hidden;
    border: 1px solid #e3ddd2;
    border-radius: 10px;
    background: #f7f4ef;
    box-shadow: 0 4px 24px rgba(30,20,10,.1);
}
.pos-form { display: contents; }

/* ─────────────────────────────────────────
   KOLOM KIRI — MENU
───────────────────────────────────────── */
.menu-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
    background: #faf8f4;
    border-right: 1px solid #e8e3da;
}

/* Header kiri */
.menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 20px 14px;
    border-bottom: 1px solid #ece8e0;
    background: white;
    flex-shrink: 0;
}
.menu-header h2 {
    margin: 0;
    font-size: 17px;
    color: #25342c;
    font-family: Georgia, serif;
}
.menu-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 20px;
    border-bottom: 1px solid #ece8e0;
    background: #fff;
    flex-shrink: 0;
}
.category-filters { display: flex; flex-wrap: wrap; gap: 6px; }
.category-filter {
    display: inline-flex;
    min-height: 30px;
    align-items: center;
    gap: 6px;
    padding: 5px 9px;
    border: 1px solid #e1ddd4;
    border-radius: 999px;
    background: #faf9f6;
    color: #5f665e;
    font: 700 10px Arial, sans-serif;
    cursor: pointer;
    transition: border-color .15s, background .15s, color .15s;
}
.category-filter:hover { border-color: #9eb4a3; }
.category-filter.is-active { border-color: #3d7a57; background: #3d7a57; color: white; }
.category-filter span { display: grid; min-width: 17px; height: 17px; place-items: center; padding: 0 4px; border-radius: 999px; background: #e9e7df; color: #59645b; font-size: 9px; }
.category-filter.is-active span { background: #ffffff2b; color: white; }
.menu-result-count { color: #8a877e; font: 10px Arial, sans-serif; white-space: nowrap; }
.search-box {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    border: 1.5px solid #ddd8cf;
    border-radius: 22px;
    background: #f7f5f0;
    color: #9a9690;
    cursor: text;
    transition: border-color .15s, box-shadow .15s;
}
.search-box:focus-within {
    border-color: #557563;
    box-shadow: 0 0 0 3px #55756318;
    background: white;
}
.search-box input {
    border: none;
    background: transparent;
    outline: none;
    font-size: 12px;
    color: #292321;
    width: 160px;
}

/* Grid menu */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 10px;
    padding: 16px 20px;
    overflow-y: auto;
    flex: 1;
    align-content: start;
}

/* Card menu */
.menu-card {
    display: flex;
    min-height: 194px;
    flex-direction: column;
    background: white;
    border: 1.5px solid #ece8e0;
    border-radius: 10px;
    overflow: hidden;
    transition: border-color .15s, box-shadow .15s;
}
.menu-card[hidden] { display: none; }
.menu-card:hover { border-color: #c0b8aa; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
.menu-card.selected {
    border-color: #3d7a57;
    box-shadow: 0 2px 12px rgba(61,122,87,.15);
}

.menu-card-top {
    display: flex;
    flex: 1;
    align-items: center;
    gap: 11px;
    padding: 12px 13px 10px;
    cursor: pointer;
}
.menu-thumb {
    width: 48px; height: 48px; flex-shrink: 0;
    border-radius: 8px; overflow: hidden;
    background: linear-gradient(135deg,#f5e8d8,#ecdbc8);
    display: grid; place-items: center;
    font-size: 24px;
}
.menu-thumb img { width: 100%; height: 100%; object-fit: cover; }
.menu-meta { min-width: 0; }
.menu-badge {
    display: inline-block;
    padding: 2px 7px; border-radius: 10px;
    background: #eef4f0; color: #4a7a60;
    font: 700 9px Arial, sans-serif;
    letter-spacing: .4px; margin-bottom: 4px;
}
.menu-name {
    display: block;
    font-size: 13px; font-weight: 700;
    color: #25342c;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.menu-price {
    display: block; margin-top: 3px;
    font: 700 12px Arial, sans-serif;
    color: #c03a2b;
}
.temperature-control { padding: 0 12px 10px; }
.temperature-label { display: block; margin-bottom: 5px; color: #8a877e; font: 700 9px Arial, sans-serif; letter-spacing: .45px; text-transform: uppercase; }
.temperature-options { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px; }
.temperature-option {
    display: flex;
    min-width: 0;
    min-height: 42px;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    gap: 3px;
    padding: 6px 9px;
    border: 1px solid #e3ddd2;
    border-radius: 7px;
    background: #faf9f6;
    color: #6b6d64;
    cursor: pointer;
    text-align: left;
    transition: border-color .15s, background .15s, color .15s;
}
.temperature-option:hover { border-color: #9eb4a3; }
.temperature-option.is-selected { border-color: #3d7a57; background: #edf5ef; color: #2e6445; box-shadow: inset 0 0 0 1px #3d7a5718; }
.temperature-option span { font: 700 10px Arial, sans-serif; }
.temperature-option strong { color: #303c33; font: 700 11px Arial, sans-serif; white-space: nowrap; }
.temperature-option.is-selected strong { color: #2e6445; }

/* Stepper di bawah card */
.stepper {
    display: flex;
    align-items: center;
    margin-top: auto;
    border-top: 1px solid #f0ece4;
}
.st-btn {
    flex: 1;
    height: 36px;
    border: none;
    background: transparent;
    color: #3d7a57;
    font-size: 20px; font-weight: 700;
    cursor: pointer;
    transition: background .1s;
    min-height: unset;
}
.st-btn:hover:not(:disabled) { background: #f0f7f2; }
.st-btn:active:not(:disabled) { background: #e0f0e8; }
.st-btn:disabled { color: #c8c3bb; cursor: default; }
.st-val {
    min-width: 38px;
    text-align: center;
    font: 700 14px Arial, sans-serif;
    color: #6b7a6e;
    border-left: 1px solid #f0ece4;
    border-right: 1px solid #f0ece4;
    padding: 8px 0;
    display: block;
}
.st-val.active { color: #c03a2b; }

.empty-menu { padding: 30px; color: #a09a92; font-size: 13px; }

/* ─────────────────────────────────────────
   KOLOM KANAN — ORDER PANEL
───────────────────────────────────────── */
.order-col {
    width: 320px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    background: #1e2d25;
    color: white;
    overflow: hidden;
}

/* Header */
.oc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 18px 14px;
    border-bottom: 1px solid rgba(255,255,255,.08);
    flex-shrink: 0;
}
.oc-title {
    display: flex; align-items: center; gap: 8px;
    font: 700 15px Arial, sans-serif; color: #c8e6d4;
}
.oc-icon { font-size: 16px; }
.oc-badge {
    padding: 3px 10px; border-radius: 20px;
    background: #c03a2b;
    font: 700 10px Arial, sans-serif;
    color: white;
}

/* Item list */
.oc-items {
    flex: 1;
    overflow-y: auto;
    min-height: 0;
}
.oc-empty {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center;
    padding: 28px 0;
    color: rgba(255,255,255,.25);
    font: 12px Arial, sans-serif; gap: 8px;
}
.oc-empty span { font-size: 30px; }
.oc-row {
    display: flex; align-items: center; gap: 8px;
    padding: 9px 18px;
    border-bottom: 1px solid rgba(255,255,255,.05);
    font-size: 12px;
}
.oc-row:last-child { border-bottom: none; }
.oc-rname { flex: 1; color: #a8d4bc; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.oc-rqty  { color: rgba(255,255,255,.35); white-space: nowrap; }
.oc-rsub  { color: #f4c07a; font-weight: 700; white-space: nowrap; margin-left: auto; }

/* Total */
.oc-total {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 18px;
    border-top: 1px solid rgba(255,255,255,.1);
    background: rgba(0,0,0,.2);
    flex-shrink: 0;
}
.oc-total span { font: 700 10px Arial, sans-serif; color: rgba(255,255,255,.5); letter-spacing: .5px; text-transform: uppercase; }
.oc-total strong { font: 700 22px Georgia, serif; color: #f4c07a; }

/* Form di order panel */
.oc-form {
    background: white;
    padding: 14px 16px 10px;
    border-top: 3px solid #3d7a57;
    display: flex;
    flex-direction: column;
    gap: 10px;
    overflow-y: auto;
    max-height: 290px;
    flex-shrink: 0;
}
.oc-field { display: flex; flex-direction: column; gap: 4px; }
.oc-field label {
    font: 700 9px Arial, sans-serif;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: #6b7a6e;
}
.oc-field input:not([type=hidden]),
.oc-field select {
    padding: 8px 10px;
    border: 1.5px solid #e0dbd2;
    border-radius: 6px;
    background: #faf9f5;
    font-size: 12px; color: #292321;
    transition: border-color .15s;
    width: 100%;
}
.oc-field input:focus, .oc-field select:focus {
    outline: none; border-color: #3d7a57;
    box-shadow: 0 0 0 3px #3d7a5720;
    background: white;
}
.oc-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }

/* Pilih meja */
.table-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
}
.tbtn {
    display: flex; align-items: center; justify-content: center;
    height: 28px;
    border: 1.5px solid #e0dbd2;
    border-radius: 5px;
    background: #f5f3ed;
    color: #3d4f3e;
    font: 700 11px Arial, sans-serif;
    cursor: pointer; transition: all .12s;
    min-height: unset; padding: 0;
}
.tbtn:hover { border-color: #7aab8a; background: #eef5f0; }
.tbtn.active { border-color: #3d7a57; background: #3d7a57; color: white; }
.tbtn-go {
    grid-column: span 3;
    font-size: 9px;
    border-style: dashed;
    color: #6e7a70;
    gap: 3px;
}
.tbtn-go.active { border-style: solid; background: #4a6b53; border-color: #4a6b53; color: white; }

/* Tombol submit */
.oc-submit {
    padding: 12px 14px;
    background: white;
    border-top: 1px solid #e8e3da;
    flex-shrink: 0;
}
.btn-save {
    display: flex; align-items: center; justify-content: space-between;
    width: 100%; padding: 12px 16px;
    border: none; border-radius: 8px;
    background: linear-gradient(135deg, #c03a2b 0%, #9a2e21 100%);
    color: white; cursor: pointer;
    box-shadow: 0 3px 12px rgba(192,58,43,.4);
    transition: opacity .15s, transform .1s;
    min-height: unset;
}
.btn-save:hover { opacity: .9; }
.btn-save:active { transform: scale(.99); }
.btn-save > span:first-child { font: 700 13px Arial, sans-serif; }
.btn-total { font: 700 14px Georgia, serif; background: rgba(255,255,255,.15); padding: 3px 9px; border-radius: 5px; }

/* ─── Responsive ─── */
@media (max-width: 860px) {
    .pos-wrap { flex-direction: column; height: auto; }
    .order-col { width: 100%; }
    .oc-form { max-height: none; }
    .menu-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .menu-grid { grid-template-columns: 1fr; }
    .menu-toolbar { align-items: flex-start; flex-direction: column; padding: 9px 14px; }
    .category-filters { width: 100%; }
    .category-filter { flex: 1; justify-content: center; }
    .menu-result-count { align-self: flex-end; }
    .table-grid { grid-template-columns: repeat(5, 1fr); }
    .tbtn-go { grid-column: span 2; }
}
</style>

<script>
const fmt = n => 'Rp' + new Intl.NumberFormat('id-ID').format(n);

const products = {};
@foreach ($products as $product)
products[{{ $product->id }}] = {
    name:  @json($product->name),
    price: {{ $product->price }},
    hotPrice: {{ $product->price }},
    coldPrice: {{ $product->cold_price ?? $product->price }},
    temperature: 'hot',
    qty:   0
};
@endforeach

const ocBadge  = document.getElementById('ocBadge');
const ocTotal  = document.getElementById('ocTotal');
const btnTotal = document.getElementById('btnTotal');
const ocRows   = document.getElementById('ocRows');
const ocEmpty  = document.getElementById('ocEmpty');

/* ── Render ringkasan order ── */
function renderOrder() {
    ocRows.innerHTML = '';
    let total = 0, count = 0;

    for (const id in products) {
        const p = products[id];
        if (p.qty <= 0) continue;
        count += p.qty;
        const sub = p.qty * p.price;
        total += sub;

        const row = document.createElement('div');
        row.className = 'oc-row';
        row.innerHTML =
            `<span class="oc-rname">${p.name}${p.temperature ? ` (${p.temperature === 'hot' ? 'Panas' : 'Dingin'})` : ''}</span>` +
            `<span class="oc-rqty">×${p.qty}</span>` +
            `<span class="oc-rsub">${fmt(sub)}</span>`;
        ocRows.appendChild(row);
    }

    ocEmpty.style.display    = count > 0 ? 'none' : 'flex';
    ocBadge.textContent      = count + ' item';
    ocBadge.style.background = count > 0 ? '#c03a2b' : 'rgba(255,255,255,.15)';
    ocTotal.textContent      = fmt(total);
    btnTotal.textContent     = fmt(total);
}

/* ── Stepper ── */
document.querySelectorAll('.stepper').forEach(st => {
    const id    = parseInt(st.dataset.id, 10);
    const minus = st.querySelector('.st-minus');
    const plus  = st.querySelector('.st-plus');
    const val   = st.querySelector('.st-val');
    const inp   = document.getElementById('qty-' + id);
    const card  = st.closest('.menu-card');
    const temperaturePicker = card.querySelector('.temperature-options');
    const temperatureInput = card.querySelector('.temperature-value');

    /* Tap area seluruh card top juga menambah */
    card.querySelector('.menu-card-top').addEventListener('click', () => {
        if (products[id].qty < 99) { products[id].qty++; refresh(); }
    });

    minus.addEventListener('click', e => { e.stopPropagation(); if (products[id].qty > 0) { products[id].qty--; refresh(); } });
    plus.addEventListener('click',  e => { e.stopPropagation(); if (products[id].qty < 99) { products[id].qty++; refresh(); } });

    if (temperaturePicker) {
        temperaturePicker.querySelectorAll('.temperature-option').forEach(option => {
            option.addEventListener('click', e => {
                e.stopPropagation();
                const temperature = option.dataset.temperature;
                temperatureInput.value = temperature;
                temperaturePicker.querySelectorAll('.temperature-option').forEach(item => {
                    const selected = item === option;
                    item.classList.toggle('is-selected', selected);
                    item.setAttribute('aria-pressed', String(selected));
                });
                products[id].temperature = temperature;
                products[id].price = temperature === 'cold' ? products[id].coldPrice : products[id].hotPrice;
                card.querySelector('.menu-price').textContent = fmt(products[id].price);
                renderOrder();
            });
        });
    } else {
        products[id].temperature = null;
    }

    function refresh() {
        const qty = products[id].qty;
        val.textContent = qty;
        inp.value       = qty;
        val.classList.toggle('active', qty > 0);
        card.classList.toggle('selected', qty > 0);
        minus.disabled = qty <= 0;
        plus.disabled  = qty >= 99;
        renderOrder();
    }
});

/* ── Filter kategori dan pencarian menu ── */
let selectedCategory = 'Semua';
const menuSearch = document.getElementById('menuSearch');
const menuResultCount = document.getElementById('menuResultCount');
const noMenuResults = document.getElementById('noMenuResults');

document.querySelectorAll('.category-filter').forEach(button => {
    button.addEventListener('click', () => {
        selectedCategory = button.dataset.category;
        document.querySelectorAll('.category-filter').forEach(filter => {
            const active = filter === button;
            filter.classList.toggle('is-active', active);
            filter.setAttribute('aria-pressed', String(active));
        });
        filterMenuCards();
    });
});

menuSearch.addEventListener('input', filterMenuCards);

function filterMenuCards() {
    const keyword = menuSearch.value.trim().toLowerCase();
    let visibleCount = 0;
    document.querySelectorAll('.menu-card').forEach(card => {
        const categoryMatches = selectedCategory === 'Semua' || card.dataset.category === selectedCategory;
        const keywordMatches = card.dataset.name.includes(keyword);
        const visible = categoryMatches && keywordMatches;
        card.hidden = !visible;
        if (visible) visibleCount++;
    });
    menuResultCount.textContent = `${visibleCount} menu`;
    noMenuResults.hidden = visibleCount > 0 || document.querySelectorAll('.menu-card').length === 0;
}

/* ── Pilih meja ── */
const tableInput = document.getElementById('table_number');
document.querySelectorAll('.tbtn').forEach(btn => {
    if (btn.dataset.table === tableInput.value || btn.hasAttribute('data-init')) {
        btn.classList.add('active');
        tableInput.value = btn.dataset.table;
    }
    btn.addEventListener('click', () => {
        const same = btn.classList.contains('active');
        document.querySelectorAll('.tbtn').forEach(b => b.classList.remove('active'));
        if (!same) { btn.classList.add('active'); tableInput.value = btn.dataset.table; }
        else tableInput.value = '';
    });
});

renderOrder();
</script>
@endsection
