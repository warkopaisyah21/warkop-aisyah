@extends('layouts.admin')

@section('title', 'QR Meja')
@section('heading', 'QR code meja')

@section('content')
    <section class="section qr-tools">
        <div class="toolbar">
            <div>
                <h2>Cetak QR untuk meja</h2>
                <p class="muted">Pindai kode untuk membuka menu dan menautkan pesanan ke nomor meja.</p>
            </div>
            <button type="button" onclick="window.print()">Cetak QR</button>
        </div>
        <div class="qr-grid">
            @foreach ($tables as $table)
                <article class="qr-card-print">
                    <img src="{{ route('tables.qr', $table, false) }}?t={{ time() }}" alt="QR meja {{ $table }}">
                    <strong>MEJA {{ $table }}</strong>
                    <span>Warkop Aisyah</span>
                </article>
            @endforeach
        </div>
    </section>
    <style>
        .qr-tools { border: 1px solid #e8e3d9; }
        .qr-tools h2 { margin-bottom: 5px; }
        .qr-tools p { margin: 0; }
        .qr-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .qr-card-print { display: grid; justify-items: center; gap: 7px; padding: 13px; border: 1px solid #e5dfd5; background: #fff; text-align: center; }
        .qr-card-print img { display: block; width: 100%; max-width: 150px; aspect-ratio: 1; }
        .qr-card-print strong { color: #263d35; font-size: 14px; }
        .qr-card-print span { color: #767970; font-size: 11px; }
        @media (max-width: 850px) { .qr-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .qr-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media print {
            body { background: white; }
            .shell { display: block; }
            aside, .top, .toolbar button { display: none !important; }
            .main { padding: 0; }
            .section { margin: 0; padding: 0; }
            .qr-grid { grid-template-columns: repeat(3, 1fr); gap: 8mm; }
            .qr-card-print { break-inside: avoid; padding: 7mm; }
            .qr-card-print img { width: 42mm; max-width: none; }
        }
    </style>
@endsection
