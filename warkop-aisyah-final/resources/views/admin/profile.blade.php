@extends('layouts.admin')

@section('title', 'Profil')
@section('heading', 'Profil akun')

@section('content')
    <section class="section profile-panel">
        <div class="profile-heading">
            <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div>
                <h2>{{ $user->name }}</h2>
                <p>{{ ucfirst($user->role) }} · Akun staf</p>
            </div>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" class="profile-form">
            @csrf
            @method('PATCH')
            <fieldset>
                <legend>Informasi akun</legend>
                <div class="profile-grid">
                    <div>
                        <label for="name">Nama lengkap</label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="255" required>
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="email">Alamat email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Ganti kata sandi</legend>
                <p class="muted">Untuk mengubah nama saja, biarkan kolom kata sandi kosong. Perubahan email dan kata sandi memerlukan kata sandi saat ini. Kata sandi baru minimal 12 karakter dan harus memuat huruf besar, huruf kecil, angka, serta simbol.</p>
                <div class="profile-grid">
                    <div>
                        <label for="current_password">Kata sandi saat ini</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password">
                        @error('current_password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="password">Kata sandi baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8">
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation">Ulangi kata sandi baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8">
                    </div>
                </div>
            </fieldset>

            <div class="profile-actions">
                <a href="{{ route('admin.dashboard') }}">Batal</a>
                <button type="submit">Simpan profil</button>
            </div>
        </form>
    </section>

    <style>
        .profile-panel { max-width: 880px; border: 1px solid #e8e3d9; }
        .profile-heading { display: flex; align-items: center; gap: 14px; padding-bottom: 20px; border-bottom: 1px solid #e9e6df; }
        .avatar { display: grid; width: 48px; height: 48px; flex: 0 0 48px; place-items: center; border-radius: 50%; background: #dce7de; color: #2b5140; font: 700 21px Georgia, serif; }
        .profile-heading h2 { margin: 0; color: #2c3e35; font: 23px Georgia, serif; }
        .profile-heading p { margin: 5px 0 0; color: #777b73; font-size: 12px; }
        .profile-form fieldset { min-width: 0; margin: 0; padding: 20px 0; border: 0; border-bottom: 1px solid #e9e6df; }
        .profile-form legend { padding: 0; color: #303b33; font: 18px Georgia, serif; }
        .profile-form .muted { margin: 6px 0 15px; }
        .profile-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
        .profile-grid label { display: block; margin: 0 0 6px; }
        .field-error { display: block; margin-top: 5px; color: #a52820; font-size: 12px; }
        .profile-actions { display: flex; align-items: center; justify-content: flex-end; gap: 16px; padding-top: 18px; }
        .profile-actions a { color: #687168; font-size: 13px; text-decoration: none; }
        .profile-actions a:hover { text-decoration: underline; }
        @media (max-width: 600px) { .profile-panel { padding: 17px; } .profile-grid { grid-template-columns: 1fr; gap: 13px; } }
    </style>
@endsection