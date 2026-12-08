
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Warkop Aisyah | Beranda</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f1ee;
            color: #292321;
            font-family: Arial, sans-serif;
        }

        .app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 18px 22px 110px;
            background: #fffdfb;
            position: relative;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: bold;
            font-size: 15px;
        }

        .logo {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            background: #e62940;
            color: white;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .table {
            background: #ffeadb;
            color: #b84a18;
            padding: 9px 12px;
            border-radius: 22px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .intro {
            margin-top: 42px;
            text-align: center;
        }

        .eyebrow {
            display: inline-block;
            padding: 9px 13px;
            background: #ffedef;
            color: #d9233a;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        h1 {
            margin: 22px 0 14px;
            font-family: Georgia, serif;
            font-size: 38px;
            line-height: 1.1;
        }

        h1 span {
            color: #e62940;
            font-style: italic;
        }

        .description {
            max-width: 300px;
            margin: 0 auto;
            color: #77706b;
            font-size: 13px;
            line-height: 1.7;
        }

        .qr-card {
            margin-top: 26px;
            padding: 16px;
            border: 1px solid #f1dcd8;
            border-radius: 24px;
            background: #fff8f5;
        }

        .qr-illustration {
            height: 210px;
            border-radius: 18px;
            background: repeating-linear-gradient(
                45deg,
                #f9e6e1,
                #f9e6e1 10px,
                #fff5f1 10px,
                #fff5f1 20px
            );
            display: grid;
            place-items: center;
        }

        .qr-code {
            display: block;
            width: 150px;
            height: 150px;
            padding: 9px;
            border: 1px solid #e9c7c1;
            background: white;
        }

        .scan-label {
            margin: 16px 0 2px;
            color: #8a817c;
            font-size: 11px;
            text-align: center;
        }

        .manual-order-label {
            margin: 7px 0 0;
            color: #8a817c;
            font-size: 10px;
            line-height: 1.5;
            text-align: center;
        }

        .start-button {
            display: block;
            width: 100%;
            margin-top: 18px;
            padding: 15px;
            border: none;
            border-radius: 13px;
            background: #e62940;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 5px 12px #e6294030;
            transition: background 0.2s, transform 0.2s;
        }

        .start-button:hover {
            background: #c91e34;
            transform: translateY(-1px);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 30px;
            text-align: center;
        }

        .feature {
            color: #766d67;
            font-size: 11px;
            line-height: 1.7;
        }

        .feature-icon {
            margin-bottom: 6px;
            font-size: 23px;
        }

        .feature strong {
            color: #403630;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            z-index: 10;
            transform: translateX(-50%);
            width: 100%;
            max-width: 430px;
            padding: 12px 8px 16px;
            display: flex;
            justify-content: space-around;
            background: white;
            border-top: 1px solid #eee7e3;
        }

        .nav-item {
            min-width: 65px;
            color: #88817c;
            text-decoration: none;
            text-align: center;
            font-size: 10px;
        }

        .nav-item span {
            display: block;
            margin-bottom: 5px;
            font-size: 20px;
        }

        .nav-item.active {
            color: #e62940;
            font-weight: bold;
        }

        @media (max-width: 350px) {
            .app {
                padding-right: 16px;
                padding-left: 16px;
            }

            h1 {
                font-size: 33px;
            }

            .qr-illustration {
                height: 180px;
            }
        }
    </style>
</head>

<body>
    <main class="app">

        <header class="header">
            <div class="brand">
                <div class="logo">♨</div>
                <span>Warkop Aisyah</span>
            </div>

            <div class="table">● MEJA {{ $tableNumber }}</div>
        </header>

        <section class="intro">
            <div class="eyebrow">
                SELAMAT DATANG DI WARKOP
            </div>

            <h1>
                Siap untuk<br>
                <span>Pesan?</span>
            </h1>

            <p class="description">
                Nikmati kemudahan memesan makanan
                langsung dari meja Anda dengan satu sentuhan.
            </p>
        </section>

        <section class="qr-card">
            <div class="qr-illustration">
                <img class="qr-code" src="{{ route('tables.qr', $tableNumber, false) . '?t=' . time() }}" alt="QR code untuk memesan dari meja {{ $tableNumber }}">
            </div>

            <p class="scan-label">
                Pindai kode untuk memesan dari meja {{ $tableNumber }}.
            </p>

            <p class="manual-order-label">
                Tidak bisa memindai dari perangkat ini? Buka menu, lalu isi nomor meja saat checkout.
            </p>

            <a href="{{ url('/menu') }}" class="start-button">
                Buka Menu Tanpa Scan →
            </a>
        </section>

        <section class="features">
            <div class="feature">
                <div class="feature-icon">♧</div>
                <strong>Cepat</strong><br>
                Pesan Langsung
            </div>

            <div class="feature">
                <div class="feature-icon">♡</div>
                <strong>Aman</strong><br>
                Pembayaran
            </div>

            <div class="feature">
                <div class="feature-icon">▦</div>
                <strong>Mudah</strong><br>
                Scan & Pesan
            </div>
        </section>

    </main>

    <nav class="bottom-nav">
        <a href="{{ url('/') }}" class="nav-item active">
            <span>⌂</span>
            Beranda
        </a>

        <a href="{{ url('/keranjang') }}" class="nav-item">
            <span>▣</span>
            Keranjang
        </a>

        <a href="{{ url('/status') }}" class="nav-item">
            <span>◷</span>
            Status
        </a>
    </nav>
</body>
</html>