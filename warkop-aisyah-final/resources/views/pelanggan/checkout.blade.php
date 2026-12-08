<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Warkop Aisyah</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #eeeae2;
            color: #292321;
            font-family: Arial, sans-serif;
        }

        /* ── Header ── */
        .co-topbar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            background: white;
            border-bottom: 1px solid #e8e3da;
        }
        .co-brand {
            display: flex; align-items: center; gap: 9px;
            font: 700 14px Arial, sans-serif; color: #25342c;
        }
        .co-logo {
            width: 34px; height: 34px;
            border-radius: 50%; background: #d94332;
            color: white; display: grid; place-items: center;
            font-size: 18px;
        }
        .co-back {
            margin-left: auto;
            color: #857a70; font-size: 12px;
            text-decoration: none;
        }
        .co-back:hover { color: #c03a2b; }

        /* ── Page ── */
        .co-page {
            width: min(100% - 28px, 860px);
            margin: 28px auto 60px;
        }
        .co-eyebrow {
            display: block;
            margin-bottom: 7px;
            color: #b54435;
            font: 700 10px Arial, sans-serif;
            letter-spacing: 1px;
        }
        h1 {
            margin: 0 0 24px;
            font: 32px Georgia, serif;
            color: #25342c;
        }

        /* ── Layout dua kolom ── */
        .co-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 280px;
            align-items: start;
            gap: 18px;
        }

        /* ── Form card ── */
        .co-form-card {
            background: white;
            border: 1px solid #e3ddd2;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 14px rgba(30,20,10,.07);
        }
        .co-form-card h2 {
            margin: 0 0 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #ece8e0;
            font: 18px Georgia, serif;
            color: #25342c;
        }

        /* ── Fields ── */
        .field { margin-bottom: 16px; }
        .field:last-child { margin-bottom: 0; }
        .field label {
            display: block; margin-bottom: 6px;
            font: 700 11px Arial, sans-serif;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #5d6e63;
        }
        .field input:not([type=hidden]),
        .field select,
        .field textarea {
            display: block; width: 100%;
            padding: 10px 13px;
            border: 1.5px solid #e0dbd2;
            border-radius: 8px;
            background: #faf9f5;
            font: 13px Arial, sans-serif;
            color: #292321;
            transition: border-color .15s, box-shadow .15s;
        }
        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: #557563;
            box-shadow: 0 0 0 3px #55756318;
            background: white;
        }
        .field textarea { resize: vertical; min-height: 80px; }
        .field select { cursor: pointer; }
        .field-error { color: #a52820; font-size: 11px; margin-top: 4px; }

        /* ── Pilih Meja (sama seperti POS) ── */
        .table-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-top: 6px;
        }
        .tbtn {
            display: flex; align-items: center; justify-content: center;
            height: 36px;
            border: 1.5px solid #ddd8cf;
            border-radius: 8px;
            background: #f5f3ed;
            color: #3d4f3e;
            font: 700 13px Arial, sans-serif;
            cursor: pointer;
            transition: all .12s;
            min-height: unset; padding: 0;
        }
        .tbtn:hover { border-color: #7aab8a; background: #eef5f0; }
        .tbtn.active { border-color: #3d7a57; background: #3d7a57; color: white; box-shadow: 0 2px 8px rgba(61,122,87,.3); }
        .tbtn-go {
            grid-column: span 3;
            font-size: 11px;
            border-style: dashed;
            color: #6e7a70; gap: 4px;
        }
        .tbtn-go.active {
            border-style: solid;
            background: #4a6b53;
            border-color: #4a6b53;
            color: white;
        }
        .table-hint {
            margin-top: 6px;
            font-size: 11px;
            color: #9a9690;
        }

        /* ── Tombol submit ── */
        .btn-order {
            display: block; width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: none; border-radius: 10px;
            background: linear-gradient(135deg, #d94332, #b83127);
            color: white;
            font: 700 14px Arial, sans-serif;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(217,67,50,.35);
            transition: opacity .15s, transform .1s;
        }
        .btn-order:hover { opacity: .92; }
        .btn-order:active { transform: scale(.99); }

        /* ── Ringkasan panel ── */
        .co-summary {
            background: white;
            border: 1px solid #e3ddd2;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 14px rgba(30,20,10,.07);
            position: sticky;
            top: 18px;
        }
        .summary-head {
            padding: 16px 18px 14px;
            background: #faf8f4;
            border-bottom: 1px solid #ece8e0;
        }
        .summary-head h2 {
            margin: 0;
            font: 700 15px Arial, sans-serif;
            color: #25342c;
        }
        .summary-items { padding: 6px 0; }
        .summary-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 18px;
            border-bottom: 1px solid #f0ece4;
            font-size: 13px;
        }
        .summary-line:last-child { border-bottom: none; }
        .summary-line-name { color: #35473c; min-width: 0; }
        .summary-line-qty  { color: #9a9690; font-size: 11px; white-space: nowrap; }
        .summary-line-price { color: #25342c; font-weight: 700; white-space: nowrap; }
        .summary-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-top: 2px solid #e3ddd2;
            background: #f5f2eb;
        }
        .summary-total-label { font: 700 12px Arial, sans-serif; color: #5d6e63; }
        .summary-total-amount { font: 700 22px Georgia, serif; color: #b53d30; }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .co-layout { grid-template-columns: 1fr; }
            .co-summary { position: static; }
            .table-grid { grid-template-columns: repeat(5, 1fr); }
            .tbtn-go { grid-column: span 2; }
        }
    </style>
</head>
<body>

<header class="co-topbar">
    <div class="co-brand">
        <div class="co-logo">♨</div>
        <span>Warkop Aisyah</span>
    </div>
    <a class="co-back" href="{{ route('cart.index') }}">← Kembali ke keranjang</a>
</header>

<main class="co-page">
    <span class="co-eyebrow">CHECKOUT</span>
    <h1>Selesaikan pesanan</h1>

    <div class="co-layout">

        {{-- ── FORM KIRI ── --}}
        <div class="co-form-card">
            <h2>Detail pesanan</h2>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                {{-- Nama pemesan --}}
                <div class="field">
                    <label for="customer_name">Nama Pemesan</label>
                    <input id="customer_name" name="customer_name"
                           value="{{ old('customer_name') }}"
                           maxlength="100" autocomplete="name"
                           placeholder="Opsional">
                    @error('customer_name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor meja — TOMBOL PILIH --}}
                <div class="field">
                    <label>Nomor Meja</label>
                    <input type="hidden" name="table_number" id="table_number"
                           value="{{ old('table_number', $tableNumber) }}">

                    <div class="table-grid">
                        <button type="button" class="tbtn tbtn-go" data-table="">
                            🥡 Bawa pulang
                        </button>
                        @foreach (range(1, 12) as $n)
                            @php $tv = str_pad($n, 2, '0', STR_PAD_LEFT); @endphp
                            <button type="button" class="tbtn" data-table="{{ $tv }}"
                                {{ (old('table_number', $tableNumber) === $tv) ? 'data-init=1' : '' }}>
                                {{ $n }}
                            </button>
                        @endforeach
                    </div>
                    <p class="table-hint">Pilih nomor meja kamu, atau "Bawa pulang" jika dibawa pergi.</p>

                    @error('table_number')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Metode pembayaran --}}
                <div class="field">
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="cash" @selected(old('payment_method', 'cash') === 'cash')>💵 Tunai di kasir</option>
                        <option value="qris" @selected(old('payment_method') === 'qris')>📱 QRIS di kasir</option>
                    </select>
                    @error('payment_method')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div class="field">
                    <label for="notes">Catatan untuk Dapur</label>
                    <textarea id="notes" name="notes" maxlength="500"
                              placeholder="Contoh: tanpa gula, tidak pedas, dll.">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                @error('cart')
                    <div class="field-error" style="margin-bottom:12px">{{ $message }}</div>
                @enderror

                <button class="btn-order" type="submit">Buat Pesanan →</button>
            </form>
        </div>

        {{-- ── RINGKASAN KANAN ── --}}
        <aside class="co-summary" aria-label="Ringkasan pesanan">
            <div class="summary-head">
                <h2>🧾 Ringkasan Pesanan</h2>
            </div>
            <div class="summary-items">
                @foreach ($items as $item)
                    <div class="summary-line">
                        <span class="summary-line-name">{{ $item['produk']->name }}@if ($item['temperature']) · {{ $item['temperature'] === 'hot' ? 'Panas' : 'Dingin' }}@endif</span>
                        <span class="summary-line-qty">×{{ $item['jumlah'] }}</span>
                        <span class="summary-line-price">Rp{{ number_format($item['price'] * $item['jumlah'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="summary-total">
                <span class="summary-total-label">TOTAL PEMBAYARAN</span>
                <span class="summary-total-amount">Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>

    </div>
</main>

<script>
    const tableInput = document.getElementById('table_number');

    document.querySelectorAll('.tbtn').forEach(btn => {
        // Set active berdasarkan value awal (dari session/old)
        if (btn.dataset.table === tableInput.value || btn.hasAttribute('data-init')) {
            btn.classList.add('active');
            if (btn.hasAttribute('data-init')) {
                tableInput.value = btn.dataset.table;
            }
        }

        btn.addEventListener('click', () => {
            const isSame = btn.classList.contains('active');
            // Reset semua
            document.querySelectorAll('.tbtn').forEach(b => b.classList.remove('active'));
            if (!isSame) {
                btn.classList.add('active');
                tableInput.value = btn.dataset.table;
            } else {
                tableInput.value = '';
            }
        });
    });
</script>
</body>
</html>
