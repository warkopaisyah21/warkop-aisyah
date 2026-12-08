@extends('layouts.admin')

@section('title', 'Laporan')
@section('heading', 'Laporan penjualan')

@section('content')
    @php
        $dailyPeak = max((int) $daily->max('total'), 1);
        $topProductPeak = max((int) $topProducts->max('quantity'), 1);
    @endphp

    <div class="report-page">
        <section class="section report-overview">
            <div class="report-toolbar">
                <div>
                    <span class="report-eyebrow">ANALISIS USAHA</span>
                    <h2>Ringkasan penjualan</h2>
                    <p>Rekap pesanan berdasarkan tanggal dibuat.</p>
                </div>
                <div class="report-toolbar-right">
                    <form class="report-filter" action="{{ route('admin.report') }}" method="GET">
                        <label for="from">Dari tanggal</label>
                        <input id="from" type="date" name="from" value="{{ $from }}" required>
                        <label for="to">Sampai tanggal</label>
                        <input id="to" type="date" name="to" value="{{ $to }}" required>
                        <button type="submit">Tampilkan laporan</button>
                    </form>
                    <a class="export-btn" href="{{ route('admin.report.csv', ['from' => $from, 'to' => $to]) }}">⬇ Ekspor CSV</a>
                </div>
            </div>

            <div class="report-period">
                <span>PERIODE LAPORAN</span>
                <strong>{{ \Carbon\Carbon::parse($from)->locale('id')->translatedFormat('d M Y') }} <i>hingga</i> {{ \Carbon\Carbon::parse($to)->locale('id')->translatedFormat('d M Y') }}</strong>
            </div>

            <div class="report-metrics">
                <article class="report-metric revenue-metric">
                    <span>Omzet pesanan lunas</span>
                    <strong>Rp{{ number_format($summary['revenue'], 0, ',', '.') }}</strong>
                    <small>Total nilai pesanan yang sudah dibayar</small>
                </article>
                <article class="report-metric">
                    <span>Pesanan dibuat</span>
                    <strong>{{ number_format($summary['orders'], 0, ',', '.') }}</strong>
                    <small>Termasuk pesanan yang belum dibayar</small>
                </article>
                <article class="report-metric unpaid-metric">
                    <span>Belum dibayar</span>
                    <strong>Rp{{ number_format($summary['unpaid'], 0, ',', '.') }}</strong>
                    <small>Perlu ditindaklanjuti di kasir</small>
                </article>
            </div>
        </section>

        <section class="section report-section">
            <div class="section-heading">
                <div>
                    <span class="report-eyebrow">TREN</span>
                    <h2>Penjualan harian</h2>
                </div>
                <span class="section-count">{{ $daily->count() }} hari dengan transaksi lunas</span>
            </div>

            @if ($daily->isNotEmpty())
                <div class="daily-chart" aria-label="Grafik batang total penjualan harian">
                    @foreach ($daily as $day)
                        @php $barWidth = max(4, (int) round(($day->total / $dailyPeak) * 100)); @endphp
                        <div class="daily-bar-row">
                            <span class="daily-date">{{ \Carbon\Carbon::parse($day->day)->locale('id')->translatedFormat('d M') }}</span>
                            <div class="daily-track" role="img" aria-label="{{ \Carbon\Carbon::parse($day->day)->locale('id')->translatedFormat('d F Y') }}: Rp{{ number_format($day->total, 0, ',', '.') }}">
                                <span class="daily-bar" style="width: {{ $barWidth }}%"></span>
                            </div>
                            <strong class="daily-value">Rp{{ number_format($day->total, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="table-wrap report-table-wrap">
                <table class="report-table">
                    <thead><tr><th>Tanggal</th><th>Transaksi lunas</th><th>Total penjualan</th></tr></thead>
                    <tbody>
                    @forelse ($daily as $day)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($day->day)->locale('id')->translatedFormat('d F Y') }}</td>
                            <td>{{ number_format($day->count, 0, ',', '.') }}</td>
                            <td class="table-money">Rp{{ number_format($day->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty-report">Belum ada pesanan lunas pada periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section report-section">
            <div class="section-heading">
                <div>
                    <span class="report-eyebrow">FAVORIT PELANGGAN</span>
                    <h2>Menu terlaris</h2>
                </div>
                <span class="section-count">{{ $topProducts->count() }} menu teratas</span>
            </div>
            <div class="table-wrap report-table-wrap">
                <table class="report-table top-products-table">
                    <thead><tr><th>#</th><th>Menu</th><th>Terjual</th><th>Nilai penjualan</th></tr></thead>
                    <tbody>
                    @forelse ($topProducts as $index => $product)
                        @php $productShare = max(4, (int) round(($product->quantity / $topProductPeak) * 100)); @endphp
                        <tr>
                            <td><span class="rank">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="top-product-name">{{ $product->product_name }}</td>
                            <td>
                                <div class="sold-cell"><strong>{{ number_format($product->quantity, 0, ',', '.') }}</strong><span class="sold-track"><span style="width: {{ $productShare }}%"></span></span></div>
                            </td>
                            <td class="table-money">Rp{{ number_format($product->revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-report">Belum ada menu terjual pada periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <style>
        .report-page { display: grid; gap: 17px; min-width: 0; }
        .report-page .section { margin: 0; border: 1px solid #e7e2d8; }
        .report-overview { padding: 22px; }
        .report-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 24px; }
        .report-toolbar-right { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
        .report-eyebrow { display: block; margin-bottom: 6px; color: #aa4638; font: 700 9px Arial, sans-serif; letter-spacing: 1px; }
        .report-toolbar h2, .section-heading h2 { margin: 0; color: #293d33; font: 23px Georgia, serif; }
        .report-toolbar p { margin: 7px 0 0; color: #74776f; font-size: 12px; }
        .report-filter { display: grid; grid-template-columns: auto 145px auto 145px auto; align-items: end; gap: 8px; }
        .report-filter label { margin: 0 0 5px; white-space: nowrap; }
        .report-filter input { min-width: 0; min-height: 37px; padding: 7px 8px; font-size: 12px; }
        .report-filter button { min-height: 37px; white-space: nowrap; }
        .export-btn { display: inline-block; padding: 8px 14px; border: 1px solid #557563; border-radius: 3px; background: #eef2ec; color: #315541; font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; }
        .export-btn:hover { background: #d6e4d8; }
        .report-period { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 20px; padding: 10px 12px; border-left: 3px solid #557563; background: #eef2ec; }
        .report-period > span { color: #667168; font: 700 9px Arial, sans-serif; letter-spacing: .6px; }
        .report-period strong { color: #34463b; font: 13px Arial, sans-serif; }
        .report-period i { padding: 0 5px; color: #7c8278; font-style: normal; font-weight: 400; }
        .report-metrics { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-top: 11px; }
        .report-metric { min-width: 0; padding: 15px 16px; border-top: 2px solid #9aa99b; background: #faf9f5; }
        .report-metric.revenue-metric { border-top-color: #d94332; }
        .report-metric.unpaid-metric { border-top-color: #bd8a48; }
        .report-metric > span { display: block; color: #687168; font-size: 11px; }
        .report-metric strong { display: block; margin-top: 8px; color: #293d33; font: 26px Georgia, serif; overflow-wrap: anywhere; }
        .report-metric small { display: block; margin-top: 6px; color: #83857e; font-size: 10px; line-height: 1.4; }
        .report-section { padding: 21px 22px 12px; }
        .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin-bottom: 15px; }
        .section-heading h2 { font-size: 21px; }
        .section-count { color: #7a7e76; font-size: 11px; }
        .daily-chart { display: grid; gap: 9px; margin: 0 0 17px; padding: 13px 14px; border: 1px solid #eeece5; background: #fcfbf8; }
        .daily-bar-row { display: grid; grid-template-columns: 54px minmax(60px, 1fr) minmax(92px, auto); align-items: center; gap: 11px; }
        .daily-date { color: #697168; font-size: 11px; }
        .daily-track, .sold-track { display: block; height: 8px; overflow: hidden; background: #e9e8df; }
        .daily-bar { display: block; height: 100%; background: #557563; }
        .daily-bar-row:first-child .daily-bar { background: #d94332; }
        .daily-value { color: #34463b; font-size: 11px; text-align: right; white-space: nowrap; }
        .report-table { min-width: 480px; }
        .report-table th { padding-top: 10px; padding-bottom: 10px; font-size: 9px; }
        .report-table td { padding-top: 12px; padding-bottom: 12px; }
        .table-money { color: #34463b; font-weight: 700; white-space: nowrap; }
        .empty-report { padding: 25px 12px !important; color: #777b73; text-align: center; }
        .rank { color: #a3a69e; font: 12px Georgia, serif; }
        .top-product-name { font-weight: 700; }
        .sold-cell { display: flex; align-items: center; gap: 10px; }
        .sold-cell strong { min-width: 22px; color: #34463b; }
        .sold-track { width: min(120px, 45%); height: 6px; }
        .sold-track span { display: block; height: 100%; background: #d8a05a; }
        @media (max-width: 1100px) {
            .report-toolbar { align-items: stretch; flex-direction: column; gap: 16px; }
            .report-toolbar-right { align-items: flex-start; }
            .report-filter { grid-template-columns: 1fr 1fr; }
            .report-filter button { grid-column: 1 / -1; justify-self: start; }
        }
        @media (max-width: 650px) {
            .report-overview, .report-section { padding: 16px; }
            .report-filter { grid-template-columns: 1fr 1fr; }
            .report-filter label { font-size: 11px; }
            .report-filter input { width: 100%; }
            .report-metrics { grid-template-columns: 1fr; gap: 8px; }
            .report-metric { padding: 12px 14px; }
            .report-metric strong { margin-top: 5px; font-size: 22px; }
            .report-metric small { margin-top: 3px; }
            .report-period { align-items: flex-start; flex-direction: column; gap: 5px; }
            .section-heading { align-items: flex-start; flex-direction: column; gap: 5px; }
            .daily-bar-row { grid-template-columns: 42px minmax(35px, 1fr) minmax(78px, auto); gap: 7px; }
            .daily-value { font-size: 10px; }
            .report-table { min-width: 430px; }
        }
    </style>
@endsection
