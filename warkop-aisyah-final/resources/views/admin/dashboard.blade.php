@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('heading', 'Ringkasan hari ini')

@section('content')
    <section class="metrics">
        <div class="metric"><span>Omzet pesanan hari ini</span><strong>Rp{{ number_format($summary['revenue'], 0, ',', '.') }}</strong></div>
        <div class="metric"><span>Pesanan dibuat hari ini</span><strong>{{ $summary['orders'] }}</strong></div>
        <div class="metric"><span>Menu tersedia</span><strong>{{ $summary['products'] }}</strong></div>
        <div class="metric"><span>Perlu diproses</span><strong>{{ $summary['pending'] }}</strong></div>
    </section>

    <section class="section">
        <div class="toolbar"><h2>Pesanan terbaru</h2><a class="button secondary" href="{{ route('admin.orders') }}">Semua pesanan</a></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status</th><th></th>@if (auth()->user()->role === 'admin')<th>Aksi</th>@endif</tr></thead>
                <tbody>
                @forelse ($latestOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong><div class="muted">{{ $order->created_at->format('H:i') }}</div></td>
                        <td>{{ $order->customer_name ?: 'Pelanggan' }}<div class="muted">{{ $order->table_number ? 'Meja '.$order->table_number : 'Bawa pulang' }}</div></td>
                        <td>{{ $order->items->sum('quantity') }}</td>
                        <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                        <td><span class="status {{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td><a href="{{ route('admin.orders') }}">Kelola</a></td>
                        @if (auth()->user()->role === 'admin')
                            <td>
                                <form action="{{ route('admin.orders.delete', $order) }}" method="POST" onsubmit="return confirm('Hapus permanen pesanan '.$order->order_number.' beserta rincian itemnya? Data ini tidak dapat dipulihkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="muted">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection