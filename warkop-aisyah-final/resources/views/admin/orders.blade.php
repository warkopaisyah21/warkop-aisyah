@extends('layouts.admin')

@section('title', 'Pesanan')
@section('heading', 'Antrean pesanan')

@section('content')
    <section class="section orders-section">
        <header class="orders-toolbar">
            <div>
                <h2>Semua pesanan</h2>
                <p>{{ $orders->total() }} transaksi</p>
            </div>
            <form class="order-filter" action="{{ route('admin.orders') }}" method="GET">
                <label for="status">Filter status</label>
                <div class="filter-controls">
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (['pending' => 'Baru', 'preparing' => 'Disiapkan', 'ready' => 'Siap', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Terapkan</button>
                </div>
            </form>
        </header>

        <div class="order-list">
            @forelse ($orders as $order)
                <article class="order-card">
                    <div class="order-main">
                        <div class="order-number">
                            <span class="field-label">NOMOR PESANAN</span>
                            <strong>{{ $order->order_number }}</strong>
                            <time>{{ $order->created_at->format('d/m/Y · H:i') }}</time>
                        </div>
                        <div class="order-customer">
                            <span class="field-label">PELANGGAN / MEJA</span>
                            <strong>{{ $order->customer_name ?: 'Pelanggan' }}</strong>
                            <span>{{ $order->table_number ? 'Meja '.$order->table_number : 'Bawa pulang' }}</span>
                        </div>
                        <div class="order-detail">
                            <span class="field-label">RINCIAN</span>
                            <strong>{{ $order->items->map(fn ($item) => $item->product_name.($item->temperature ? ' ('.($item->temperature === 'hot' ? 'Panas' : 'Dingin').')' : '').' × '.$item->quantity)->join(', ') }}</strong>
                            @if ($order->notes)<span class="order-note">Catatan: {{ $order->notes }}</span>@endif
                        </div>
                        <div class="order-total">
                            <span class="field-label">TOTAL</span>
                            <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
                            <span class="status {{ $order->status }}">{{ ['pending' => 'Baru', 'preparing' => 'Disiapkan', 'ready' => 'Siap', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->status] ?? ucfirst($order->status) }}</span>
                        </div>
                    </div>

                    <div class="order-footer">
                        <span class="payment-state {{ $order->payment_status === 'paid' ? 'is-paid' : '' }}">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum dibayar' }} · {{ strtoupper($order->payment_method) }}
                        </span>
                        <div class="order-actions">
                            <form class="order-update" action="{{ route('admin.orders.update', $order) }}" method="POST">
                                @csrf @method('PATCH')
                                <label>Status
                                    <select name="status">
                                        @foreach (['pending' => 'Baru', 'preparing' => 'Disiapkan', 'ready' => 'Siap', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>Pembayaran
                                    <select name="payment_status">
                                        <option value="unpaid" @selected($order->payment_status === 'unpaid')>Belum dibayar</option>
                                        <option value="paid" @selected($order->payment_status === 'paid')>Lunas</option>
                                    </select>
                                </label>
                                <button type="submit">Simpan perubahan</button>
                            </form>
                            @if (auth()->user()->role === 'admin')
                                <form class="order-delete" action="{{ route('admin.orders.delete', $order) }}" method="POST" onsubmit="return confirm('Hapus permanen pesanan {{ $order->order_number }} beserta rincian itemnya? Data ini tidak dapat dipulihkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="danger" type="submit">Hapus pesanan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-orders">
                    <strong>Belum ada pesanan</strong>
                    <span>Pesanan yang sesuai filter akan tampil di sini.</span>
                </div>
            @endforelse
        </div>
        <div class="pagination">{{ $orders->links() }}</div>
    </section>
    <style>
        .orders-section { padding: 22px; }
        .orders-toolbar { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 18px; }
        .orders-toolbar h2 { margin: 0; color: #2c3e35; font: 22px Georgia, serif; }
        .orders-toolbar p { margin: 5px 0 0; color: #767970; font-size: 12px; }
        .order-filter { width: min(100%, 290px); }
        .order-filter label, .order-update label { display: block; margin: 0; color: #73776e; font-size: 11px; font-weight: 700; }
        .filter-controls { display: flex; gap: 8px; margin-top: 5px; }
        .filter-controls select { flex: 1; }
        .order-list { display: grid; gap: 11px; }
        .order-card { padding: 16px 17px 13px; border: 1px solid #e7e3da; border-left: 3px solid #527664; background: #fff; }
        .order-main { display: grid; grid-template-columns: minmax(155px, 1.15fr) minmax(110px, .8fr) minmax(150px, 1.3fr) minmax(105px, .7fr); gap: 18px; align-items: start; }
        .order-main > div { min-width: 0; }
        .field-label { display: block; margin-bottom: 6px; color: #85877f; font-size: 9px; font-weight: 700; }
        .order-number strong, .order-customer strong, .order-detail strong, .order-total strong { display: block; color: #292d29; font-size: 13px; line-height: 1.4; overflow-wrap: anywhere; }
        .order-number time, .order-customer > span:not(.field-label), .order-note { display: block; margin-top: 4px; color: #777b73; font-size: 11px; line-height: 1.45; }
        .order-note { color: #8b6c3d; }
        .order-total strong { margin-bottom: 7px; white-space: nowrap; }
        .order-total .status { padding: 4px 7px; }
        .order-footer { display: flex; align-items: center; gap: 12px; margin-top: 13px; padding-top: 12px; border-top: 1px solid #efede7; }
        .payment-state { align-self: center; margin-right: auto; color: #8b6c3d; font-size: 11px; font-weight: 700; }
        .payment-state.is-paid { color: #39734d; }
        .order-actions { display: flex; align-items: end; gap: 8px; }
        .order-update { display: grid; grid-template-columns: 120px 120px auto; align-items: end; gap: 8px; }
        .order-update select { min-height: 35px; margin-top: 4px; padding: 7px 9px; font-size: 12px; }
        .order-update button { min-height: 35px; white-space: nowrap; }
        .order-delete button { min-height: 35px; white-space: nowrap; }
        .empty-orders { display: grid; justify-items: center; gap: 6px; padding: 42px 16px; border: 1px dashed #d9d7ce; color: #777b73; text-align: center; }
        .empty-orders strong { color: #39483e; font: 19px Georgia, serif; }
        @media (max-width: 1050px) {
            .orders-section { padding: 16px; }
            .order-main { grid-template-columns: minmax(140px, 1fr) minmax(100px, .8fr) minmax(140px, 1.2fr); gap: 13px; }
            .order-total { grid-column: 1 / -1; display: flex; align-items: center; gap: 9px; }
            .order-total .field-label { margin: 0; }
            .order-total strong { margin: 0 auto 0 0; }
            .order-footer { flex-wrap: wrap; }
            .order-actions { margin-left: auto; }
        }
        @media (max-width: 700px) {
            .orders-toolbar { align-items: stretch; flex-direction: column; gap: 13px; }
            .order-filter { width: 100%; }
            .order-main { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 12px; }
            .order-detail { grid-column: 1 / -1; }
            .order-total { grid-column: auto; display: grid; align-content: start; justify-items: start; gap: 5px; }
            .order-total strong { margin: 0; }
            .order-footer { align-items: stretch; flex-direction: column; }
            .payment-state { margin: 0 0 3px; }
            .order-actions { align-items: stretch; flex-direction: column; margin: 0; }
            .order-update { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .order-update button { grid-column: 1 / -1; }
            .order-delete button { width: 100%; }
        }
        @media (max-width: 390px) { .order-update { grid-template-columns: 1fr; } .order-update button { grid-column: auto; } }
    </style>
@endsection