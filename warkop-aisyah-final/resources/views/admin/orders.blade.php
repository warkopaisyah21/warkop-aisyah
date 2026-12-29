@extends('layouts.admin')

@section('title', 'Pesanan')
@section('heading', 'Antrean pesanan')

@section('content')
    @php
        $statusMap = [
            'pending'   => ['label' => 'Baru',       'tone' => 'pending',   'next' => 'preparing'],
            'preparing' => ['label' => 'Disiapkan',  'tone' => 'preparing', 'next' => 'ready'],
            'ready'     => ['label' => 'Siap',       'tone' => 'ready',     'next' => 'completed'],
            'completed' => ['label' => 'Selesai',    'tone' => 'completed', 'next' => 'cancelled'],
            'cancelled' => ['label' => 'Dibatalkan', 'tone' => 'cancelled', 'next' => 'pending'],
        ];
        $paymentMap = [
            'unpaid' => ['label' => 'Belum dibayar', 'tone' => 'unpaid', 'icon' => '●', 'next' => 'paid'],
            'paid'   => ['label' => 'Lunas',         'tone' => 'paid',   'icon' => '✓', 'next' => 'unpaid'],
        ];
    @endphp

    <section class="section orders-section">
        <header class="orders-toolbar">
            <div class="orders-title-group">
                <span class="orders-icon" aria-hidden="true">🧾</span>
                <div>
                    <h2>Semua pesanan</h2>
                    <p>{{ $orders->total() }} transaksi</p>
                </div>
            </div>
            <form class="order-filter" action="{{ route('admin.orders') }}" method="GET">
                <label for="status">Filter status</label>
                <div class="filter-controls">
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach ($statusMap as $value => $meta)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                    <button class="filter-submit" type="submit">Terapkan</button>
                </div>
            </form>
        </header>

        <div class="order-list">
            @forelse ($orders as $order)
                @php
                    $currentStatus = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'tone' => 'pending', 'next' => 'preparing'];
                    $currentPayment = $paymentMap[$order->payment_status] ?? $paymentMap['unpaid'];
                @endphp
                <article class="order-card" data-order-card>
                    <div class="order-main">
                        <div class="order-number">
                            <span class="field-label">NOMOR PESANAN</span>
                            <strong>{{ $order->order_number }}</strong>
                            <time>{{ $order->created_at->format('d/m/Y · H:i') }}</time>
                            <span class="payment-meta {{ $order->payment_status === 'paid' ? 'is-paid' : '' }}">
                                {{ $currentPayment['label'] }} · {{ strtoupper($order->payment_method) }}
                            </span>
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
                            <span class="status-tag tone-{{ $currentStatus['tone'] }}" data-status-badge>{{ $currentStatus['label'] }}</span>
                        </div>
                    </div>

                    <div class="order-footer">
                        <form class="order-update" id="order-update-{{ $order->id }}" action="{{ route('admin.orders.update', $order) }}" method="POST" data-order-form>
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $order->status }}" data-initial="{{ $order->status }}" data-status-input>
                            <input type="hidden" name="payment_status" value="{{ $order->payment_status }}" data-initial="{{ $order->payment_status }}" data-payment-input>

                            <div class="pill-control">
                                <span class="field-label">STATUS</span>
                                <button type="button"
                                        class="pill-btn tone-{{ $currentStatus['tone'] }}"
                                        data-cycle-status
                                        title="Klik untuk ubah status pesanan">
                                    <span class="pill-dot" aria-hidden="true">●</span>
                                    <span data-pill-text>{{ $currentStatus['label'] }}</span>
                                </button>
                            </div>

                            <div class="pill-control">
                                <span class="field-label">PEMBAYARAN</span>
                                <button type="button"
                                        class="pill-btn tone-{{ $currentPayment['tone'] }}"
                                        data-toggle-payment
                                        title="Klik untuk ubah status pembayaran">
                                    <span class="pill-icon" aria-hidden="true" data-pill-icon>{{ $currentPayment['icon'] }}</span>
                                    <span data-pill-text>{{ $currentPayment['label'] }}</span>
                                </button>
                            </div>
                        </form>

                        <div class="order-actions">
                            <button class="save-btn" type="submit" form="order-update-{{ $order->id }}" data-save-btn>Simpan perubahan</button>
                            @if (auth()->user()->role === 'admin')
                                <form class="order-delete" action="{{ route('admin.orders.delete', $order) }}" method="POST" onsubmit="return confirm('Hapus permanen pesanan {{ $order->order_number }} beserta rincian itemnya? Data ini tidak dapat dipulihkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn" type="submit">Hapus pesanan</button>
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
        .orders-section {
            padding: 22px;
            border: 1px solid #e7e2d8;
            border-radius: 12px;
            box-shadow: 0 4px 18px #1f2b240c;
        }
        .orders-toolbar {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }
        .orders-title-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .orders-icon {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 9px;
            border: 1px solid #dce5de;
            background: #eef4ef;
            font-size: 18px;
        }
        .orders-toolbar h2 {
            margin: 0;
            color: #1f3329;
            font: 700 22px Georgia, serif;
        }
        .orders-toolbar p {
            margin: 4px 0 0;
            color: #767970;
            font-size: 12px;
        }
        .order-filter {
            width: min(100%, 310px);
        }
        .order-filter label {
            display: block;
            margin: 0;
            color: #5d645d;
            font-size: 11px;
            font-weight: 700;
        }
        .filter-controls {
            display: flex;
            gap: 8px;
            margin-top: 6px;
        }
        .filter-controls select {
            flex: 1;
            border-radius: 8px;
            border-color: #dcd7cc;
        }
        .filter-submit {
            min-height: 38px;
            padding: 0 16px;
            border-radius: 8px;
            background: #23593e;
            white-space: nowrap;
        }
        .filter-submit:hover { background: #1b4630; }

        .order-list {
            display: grid;
            gap: 12px;
        }
        .order-card {
            padding: 16px 18px 14px;
            border: 1px solid #e6e1d7;
            border-left: 4px solid #3d6b56;
            border-radius: 11px;
            background: #ffffff;
            transition: border-color .15s, box-shadow .15s;
        }
        .order-card.has-changes {
            border-color: #d9a04c;
            border-left-color: #d94332;
            box-shadow: 0 4px 16px #d9433214;
        }
        .order-main {
            display: grid;
            grid-template-columns: minmax(165px, 1.15fr) minmax(110px, .8fr) minmax(160px, 1.35fr) minmax(95px, .65fr);
            gap: 16px;
            align-items: start;
        }
        .order-main > div { min-width: 0; }
        .field-label {
            display: block;
            margin-bottom: 5px;
            color: #7c8178;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .35px;
        }
        .order-number strong,
        .order-customer strong,
        .order-detail strong,
        .order-total strong {
            display: block;
            color: #212622;
            font-size: 13px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }
        .order-number time,
        .order-customer > span:not(.field-label),
        .order-note {
            display: block;
            margin-top: 4px;
            color: #737870;
            font-size: 11px;
            line-height: 1.45;
        }
        .order-note { color: #8b6c3d; }
        .payment-meta {
            display: inline-block;
            margin-top: 6px;
            color: #9e5d18;
            font-size: 11px;
            font-weight: 700;
        }
        .payment-meta.is-paid { color: #2b6e44; }
        .order-total strong {
            margin-bottom: 6px;
            white-space: nowrap;
        }

        .status-tag {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            justify-content: space-between;
            gap: 12px 16px;
            margin-top: 14px;
            padding-top: 13px;
            border-top: 1px solid #efede7;
        }
        .order-update {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 10px;
        }
        .pill-control {
            display: flex;
            flex-direction: column;
        }
        .pill-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 124px;
            height: 36px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1.5px solid transparent;
            font: 700 12px Arial, sans-serif;
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
            transition: transform .1s, box-shadow .15s, filter .15s;
        }
        .pill-btn:hover {
            filter: brightness(.97);
            box-shadow: 0 2px 8px #00000014;
        }
        .pill-btn:active { transform: scale(.97); }
        .pill-dot, .pill-icon {
            font-size: 11px;
            line-height: 1;
        }

        /* Status & payment tones */
        .tone-pending   { background: #f2f1ed; color: #545952; border-color: #d8d5cc; }
        .tone-preparing { background: #fef4dd; color: #9a6507; border-color: #f0d08a; }
        .tone-ready     { background: #e6f2fc; color: #195e9b; border-color: #9ec9ee; }
        .tone-completed { background: #e6f5eb; color: #1d6b3b; border-color: #9dd4af; }
        .tone-cancelled { background: #fdeaea; color: #ad2b2b; border-color: #f2b1b1; }
        .tone-unpaid    { background: #fdeaea; color: #ad2b2b; border-color: #f2b1b1; }
        .tone-paid      { background: #e6f5eb; color: #1d6b3b; border-color: #9dd4af; }

        .order-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }
        .order-delete { margin: 0; }
        .save-btn,
        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 16px;
            border-radius: 8px;
            font: 700 12px Arial, sans-serif;
            white-space: nowrap;
        }
        .save-btn {
            border: 1px solid #c53022;
            background: #d93829;
            color: #ffffff;
            transition: background .15s, box-shadow .15s;
        }
        .save-btn:hover { background: #b82b1e; }
        .order-card.has-changes .save-btn {
            background: #b82b1e;
            box-shadow: 0 0 0 3px #d938292b;
        }
        .delete-btn {
            border: 1px solid #f0c9c4;
            background: #fae9e7;
            color: #a13126;
        }
        .delete-btn:hover { background: #f5d8d4; }

        .empty-orders {
            display: grid;
            justify-items: center;
            gap: 6px;
            padding: 42px 16px;
            border: 1px dashed #d9d7ce;
            border-radius: 10px;
            color: #777b73;
            text-align: center;
        }
        .empty-orders strong { color: #39483e; font: 19px Georgia, serif; }

        @media (max-width: 900px) {
            .order-main {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px 12px;
            }
            .order-detail { grid-column: 1 / -1; }
        }
        @media (max-width: 680px) {
            .orders-section { padding: 15px; }
            .orders-toolbar { align-items: stretch; flex-direction: column; gap: 13px; }
            .order-filter { width: 100%; }
            .order-footer { align-items: stretch; flex-direction: column; }
            .order-update {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .pill-btn { width: 100%; min-width: 0; }
            .order-actions {
                width: 100%;
                margin-left: 0;
            }
            .save-btn { flex: 1; }
            .order-delete { flex: 1; }
            .delete-btn { width: 100%; }
        }
        @media (max-width: 420px) {
            .order-update { grid-template-columns: 1fr; }
            .order-actions { flex-direction: column; }
            .save-btn, .order-delete { width: 100%; }
        }
    </style>

    <script>
        const STATUS_FLOW = {
            pending:   { label: 'Baru',       tone: 'pending',   next: 'preparing' },
            preparing: { label: 'Disiapkan',  tone: 'preparing', next: 'ready' },
            ready:     { label: 'Siap',       tone: 'ready',     next: 'completed' },
            completed: { label: 'Selesai',    tone: 'completed', next: 'cancelled' },
            cancelled: { label: 'Dibatalkan', tone: 'cancelled', next: 'pending' },
        };

        const PAYMENT_FLOW = {
            unpaid: { label: 'Belum dibayar', tone: 'unpaid', icon: '●', next: 'paid' },
            paid:   { label: 'Lunas',         tone: 'paid',   icon: '✓', next: 'unpaid' },
        };

        const TONE_CLASSES = [
            'tone-pending', 'tone-preparing', 'tone-ready', 'tone-completed', 'tone-cancelled',
            'tone-unpaid', 'tone-paid',
        ];

        function applyTone(el, tone) {
            el.classList.remove(...TONE_CLASSES);
            el.classList.add('tone-' + tone);
        }

        function syncDirtyState(card) {
            const statusInput = card.querySelector('[data-status-input]');
            const paymentInput = card.querySelector('[data-payment-input]');
            const dirty = statusInput.value !== statusInput.dataset.initial
                || paymentInput.value !== paymentInput.dataset.initial;
            card.classList.toggle('has-changes', dirty);
        }

        document.querySelectorAll('[data-order-card]').forEach(card => {
            const statusBtn = card.querySelector('[data-cycle-status]');
            const paymentBtn = card.querySelector('[data-toggle-payment]');
            const statusInput = card.querySelector('[data-status-input]');
            const paymentInput = card.querySelector('[data-payment-input]');
            const statusBadge = card.querySelector('[data-status-badge]');

            statusBtn.addEventListener('click', () => {
                const current = STATUS_FLOW[statusInput.value] || STATUS_FLOW.pending;
                const nextKey = current.next;
                const next = STATUS_FLOW[nextKey];

                statusInput.value = nextKey;
                statusBtn.querySelector('[data-pill-text]').textContent = next.label;
                applyTone(statusBtn, next.tone);

                if (statusBadge) {
                    statusBadge.textContent = next.label;
                    applyTone(statusBadge, next.tone);
                }

                syncDirtyState(card);
            });

            paymentBtn.addEventListener('click', () => {
                const current = PAYMENT_FLOW[paymentInput.value] || PAYMENT_FLOW.unpaid;
                const nextKey = current.next;
                const next = PAYMENT_FLOW[nextKey];

                paymentInput.value = nextKey;
                paymentBtn.querySelector('[data-pill-text]').textContent = next.label;
                paymentBtn.querySelector('[data-pill-icon]').textContent = next.icon;
                applyTone(paymentBtn, next.tone);

                syncDirtyState(card);
            });
        });
    </script>
@endsection
