<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk staf - Warkop Aisyah</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 20px; background: #ece7df; color: #292321; font: 14px Arial, sans-serif; }
        main { width: min(100%, 420px); padding: 32px; background: #fffdf9; }
        .brand { color: #a83c2e; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        h1 { margin: 8px 0 24px; font: 34px Georgia, serif; }
        label { display: block; margin: 15px 0 6px; font-weight: 700; }
        input { width: 100%; padding: 12px; border: 1px solid #d8cfc3; border-radius: 3px; font: inherit; }
        button { width: 100%; margin-top: 22px; padding: 13px; border: 0; border-radius: 3px; background: #d94332; color: white; font-weight: 700; cursor: pointer; }
        .error { margin-top: 6px; color: #a52820; font-size: 12px; }
        .back { display: inline-block; margin-top: 18px; color: #766d62; text-decoration: none; }
    </style>
</head>
<body>
<main>
    <div class="brand">Warkop Aisyah · Staf</div>
    <h1>Masuk ke panel</h1>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        @error('email') <div class="error">{{ $message }}</div> @enderror
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <label><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
        <button type="submit">Masuk</button>
    </form>
    <a class="back" href="{{ route('home') }}">← Kembali ke situs</a>
</main>
</body>
</html>