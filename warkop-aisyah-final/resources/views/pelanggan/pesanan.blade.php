<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan {{ $order->order_number }} - Warkop Aisyah</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #eeeae2;
            color: #292321;
            font-family: Arial, sans-serif;
        }

        /* ── Page ── */
        .co-page {
            width: min(100% - 28px, 520px);
            margin: 40px auto 48px;
        }

        /* ── Success Hero ── */
        .hero {
            text-align: center;
            padding: 40px 28px 32px;
            background: white;
            border: 1px solid #e3ddd2;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(30,20,10,.08);
            margin-bottom: 14px;
        }
        .hero-check-ring {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: #eaf5ef;
            border: 3px solid #3d7a57;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            animation: pop .4s cubic-bezier(.36,.07,.19,.97) both;
        }
        @keyframes pop {
            0%   { transform: scale(0); opacity: 0; }
            70%  { transform: scale(1.12); }
            100% { transform: scale(1); opacity: 1; }
        }
        .hero-check-ring svg { width: 36px; height: 36px; }
        .hero h1 {
            margin: 0 0 6px;
            font: 700 28px Georgia, serif;
            color: #25342c;
        }
        .hero-sub {
            margin: 0 0 22px;
            color: #7a7268;
            font-size: 13px;
        }

        /* ── Nomor pesanan ── */
        .order-number-box {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            background: #fff4f2;
            border: 1.5px dashed #d94332;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .order-number-label {
            font: 700 10px Arial, sans-serif;
            letter-spacing: 1px;
            color: #9a9690;
            text-transform: uppercase;
        }
        .order-number-value {
            font: 700 18px Georgia, serif;
            color: #b83127;
            letter-spacing: .5px;
        }

        /* ── Status badges ── */
        .badges {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 99px;
            font: 700 11px Arial, sans-serif;
            letter-spacing: .3px;
        }
        .badge-pending  { background: #fef9e7; color: #856404; border: 1px solid #f5d97a; }
        .badge-preparing{ background: #e8f0fe; color: #1a56db; border: 1px solid #93b4fa; }
        .badge-ready    { background: #eaf5ef; color: #1a7a45; border: 1px solid #6fcf97; }
        .badge-completed{ background: #f4f4f4; color: #666;    border: 1px solid #ccc; }
        .badge-cancelled{ background: #fde8e8; color: #c03a2b; border: 1px solid #f5a9a9; }
        .badge-paid     { background: #eaf5ef; color: #1a7a45; border: 1px solid #6fcf97; }
        .badge-unpaid   { background: #fff4e3; color: #b45309; border: 1px solid #f5c97a; }
        .badge-meja     { background: #f0ecff; color: #5b33c1; border: 1px solid #c4b5fd; }

        /* ── Info card (items + total) ── */
        .info-card {
            background: white;
            border: 1px solid #e3ddd2;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 14px rgba(30,20,10,.07);
            margin-bottom: 16px;
        }
        .info-card-head {
            padding: 14px 18px 12px;
            background: #faf8f4;
            border-bottom: 1px solid #ece8e0;
            font: 700 12px Arial, sans-serif;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: #5d6e63;
        }
        .item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 18px;
            border-bottom: 1px solid #f0ece4;
            font-size: 13px;
        }
        .item-row:last-child { border-bottom: none; }
        .item-name { color: #35473c; flex: 1; min-width: 0; }
        .item-qty  { color: #9a9690; font-size: 11px; white-space: nowrap; }
        .item-price { font-weight: 700; color: #25342c; white-space: nowrap; }
        .total-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-top: 2px solid #e3ddd2;
            background: #f5f2eb;
        }
        .total-label  { font: 700 11px Arial, sans-serif; letter-spacing: .5px; text-transform: uppercase; color: #5d6e63; }
        .total-amount { font: 700 24px Georgia, serif; color: #b53d30; }

        /* ── Tombol aksi ── */
        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 14px;
            border: none; border-radius: 10px;
            background: linear-gradient(135deg, #d94332, #b83127);
            color: white;
            font: 700 14px Arial, sans-serif;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(217,67,50,.3);
            transition: opacity .15s, transform .1s;
        }
        .btn-primary:hover { opacity: .92; }
        .btn-primary:active { transform: scale(.99); }
        .btn-secondary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 13px;
            border: 1.5px solid #c8c0b4;
            border-radius: 10px;
            background: white;
            color: #3d5a47;
            font: 700 13px Arial, sans-serif;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .btn-secondary:hover { background: #f5f2eb; border-color: #a0967d; }

        /* ── Bottom nav ── */
    </style>
</head>
<body>

<main class="co-page">

    {{-- ── HERO SUKSES ── --}}
    <div class="hero">
        <div class="hero-check-ring">
            <svg viewBox="0 0 24 24" fill="none" stroke="#3d7a57" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h1>Pesanan Diterima! 🎉</h1>
        <p class="hero-sub">Pesananmu sedang diproses dapur. Simpan nomor di bawah ya!</p>

        <div class="order-number-box">
            <div>
                <div class="order-number-label">Nomor Pesanan</div>
                <div class="order-number-value">{{ $order->order_number }}</div>
            </div>
        </div>

        <div class="badges">
            {{-- Status pesanan --}}
            @php
                $statusLabel = [
                    'pending'   => '⏳ Menunggu',
                    'preparing' => '👨‍🍳 Sedang Diproses',
                    'ready'     => '✅ Siap Diambil',
                    'completed' => '☑ Selesai',
                    'cancelled' => '✕ Dibatalkan',
                ][$order->status] ?? ucfirst($order->status);
            @endphp
            <span class="badge badge-{{ $order->status }}">{{ $statusLabel }}</span>

            {{-- Status pembayaran --}}
            @if ($order->payment_status === 'paid')
                <span class="badge badge-paid">💚 Lunas</span>
            @else
                <span class="badge badge-unpaid">🕐 Bayar di Kasir</span>
            @endif

            {{-- Meja --}}
            @if ($order->table_number)
                <span class="badge badge-meja">🪑 Meja {{ ltrim($order->table_number, '0') ?: $order->table_number }}</span>
            @else
                <span class="badge badge-meja">🥡 Bawa Pulang</span>
            @endif
        </div>
    </div>

    {{-- ── DAFTAR ITEM ── --}}
    <div class="info-card">
        <div class="info-card-head">🧾 Rincian Pesanan</div>

        @foreach ($order->items as $item)
            <div class="item-row">
                <span class="item-name">{{ $item->product_name }}@if ($item->temperature) · {{ $item->temperature === 'hot' ? 'Panas' : 'Dingin' }}@endif</span>
                <span class="item-qty">×{{ $item->quantity }}</span>
                <span class="item-price">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach

        <div class="total-row">
            <span class="total-label">Total Pembayaran</span>
            <span class="total-amount">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- ── TOMBOL AKSI ── --}}
    <div class="actions">
        <a class="btn-secondary" href="{{ route('orders.status') }}">
            ◷ Cek Status Pesanan
        </a>
        <a class="btn-primary" href="{{ route('menu') }}">
            Pesan Lagi →
        </a>
    </div>

</main>

</body>
</html>
