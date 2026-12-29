@extends('layouts.admin')

@section('title', 'Menu')
@section('heading', 'Kelola menu')
@section('hideTop', true)

@section('content')
    <style>
        .menu-page { display: grid; min-width: 0; max-width: 100%; gap: 18px; }
        .menu-panel { min-width: 0; max-width: 100%; }
        .menu-panel { border: 1px solid #e8e3d9; border-radius: 4px; box-shadow: 0 5px 18px #273b3210; }
        .menu-panel h2 { color: #2c3e35; }
        .product-thumb { display: inline-grid; width: 42px; height: 42px; margin-right: 9px; place-items: center; object-fit: cover; vertical-align: middle; background: #f0e4d4; }
        .product-name { white-space: nowrap; }
        .upload-preview { display: block; width: 96px; height: 96px; margin-top: 10px; border: 1px solid #e4ddd2; border-radius: 3px; object-fit: cover; background: #f0e4d4; }
        .upload-preview[hidden] { display: none !important; }
        input[type=file] { min-height: 42px; padding: 6px; background: #faf9f6; }
        input[type=file]::file-selector-button { margin-right: 10px; padding: 8px 11px; border: 0; border-radius: 2px; background: #e9e6dd; color: #35483e; font: 700 12px Arial, sans-serif; cursor: pointer; }
        .menu-table { min-width: 560px; }
        .menu-table th { padding-top: 12px; padding-bottom: 12px; }
        .menu-table td { padding-top: 9px; padding-bottom: 9px; }
        .price-variants { display: grid; justify-items: start; gap: 4px; }
        .price-variant { display: inline-flex; align-items: center; gap: 8px; padding: 4px 8px; border-radius: 5px; background: #f3f5f1; font: 11px Arial, sans-serif; white-space: nowrap; }
        .price-variant span { min-width: 39px; color: #647064; font-weight: 700; }
        .price-variant strong { color: #30483a; }
        .price-variant.cold { background: #f0f4f7; }
        .price-variant.cold span { color: #607989; }
        .price-variant.cold strong { color: #35566a; }
        .edit-button { padding: 7px 10px; background: #e9eee9; color: #315541; }
        .edit-dialog { width: min(480px, calc(100% - 28px)); max-height: min(82vh, 760px); padding: 0; border: 1px solid #dcd6cc; border-radius: 5px; color: #282a27; box-shadow: 0 22px 70px #17241f40; }
        .edit-dialog::backdrop { background: #18241fcc; }
        .dialog-head { position: sticky; top: 0; display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #e8e5de; background: #fffdf9; }
        .dialog-head h2 { margin: 0; font: 21px Georgia, serif; }
        .dialog-close { padding: 6px 10px; background: #ece9e2; color: #39463e; }
        .dialog-body { padding: 18px 20px; }
        .dialog-body label { margin: 0 0 13px; }
        .dialog-actions { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 16px; }
        @media (max-width: 650px) { .product-name { white-space: normal; } .menu-panel { padding: 14px; } }
    </style>
    <div class="menu-page">
    <section class="section menu-panel">
        <h2>Tambah menu</h2>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div><label for="name">Nama menu</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="120"></div>
                <div><label for="category">Kategori</label><select id="category" name="category" data-category-select required><option value="">Pilih kategori</option>@foreach (['Makanan', 'Minuman'] as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach</select></div>
                <div><label for="price">Harga menu / panas (Rp)</label><input id="price" name="price" type="text" inputmode="numeric" data-price-format value="{{ old('price') }}" placeholder="8.000" required></div>
                <div data-cold-price-field @if (old('category') !== 'Minuman') hidden @endif><label for="cold_price">Harga dingin (Rp)</label><input id="cold_price" name="cold_price" type="text" inputmode="numeric" data-price-format value="{{ old('cold_price') }}" placeholder="10.000" @required(old('category') === 'Minuman')></div>
                <div><label for="image">Foto menu</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input required><img class="upload-preview" data-image-preview alt="Pratinjau foto menu" hidden></div>
                <div><label for="description">Deskripsi</label><input id="description" name="description" value="{{ old('description') }}" maxlength="500"></div>
                <div><label for="available">Ketersediaan</label><select id="available" name="is_available"><option value="1">Tersedia</option><option value="0">Tidak tersedia</option></select></div>
            </div>
            <p><button type="submit">Tambah menu</button></p>
        </form>
    </section>

    <section class="section menu-panel">
        <div class="toolbar"><h2>Daftar menu</h2><span class="muted">{{ $products->total() }} menu</span></div>
        <div class="table-wrap">
            <table class="menu-table">
                <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Kelola</th></tr></thead>
                <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @if ($product->image_path)
                                <img class="product-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="Foto {{ $product->name }}">
                            @else
                                <span class="product-thumb" aria-hidden="true">{{ $product->emoji }}</span>
                            @endif
                            <strong class="product-name">{{ $product->name }}</strong>
                        </td>
                        <td>{{ $product->category }}</td>
                        <td>
                            @if ($product->category === 'Minuman')
                                <div class="price-variants">
                                    <span class="price-variant"><span>Panas</span><strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong></span>
                                    <span class="price-variant cold"><span>Dingin</span><strong>Rp{{ number_format($product->cold_price ?? $product->price, 0, ',', '.') }}</strong></span>
                                </div>
                            @else
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            @endif
                        </td>
                        <td><span class="status {{ $product->is_available ? 'ready' : 'cancelled' }}">{{ $product->is_available ? 'Tersedia' : 'Habis' }}</span></td>
                        <td>
                            <button class="edit-button" type="button" onclick="document.getElementById('edit-product-{{ $product->id }}').showModal()">Edit</button>
                            <dialog class="edit-dialog" id="edit-product-{{ $product->id }}">
                                <div class="dialog-head"><h2>Edit menu</h2><button class="dialog-close" type="button" onclick="this.closest('dialog').close()" aria-label="Tutup">×</button></div>
                                <div class="dialog-body">
                                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                                    @csrf @method('PATCH')
                                    <label>Nama<input name="name" value="{{ $product->name }}" required maxlength="120"></label>
                                    <label>Kategori<select name="category" data-category-select required>@foreach (['Makanan', 'Minuman'] as $category)<option value="{{ $category }}" @selected($product->category === $category)>{{ $category }}</option>@endforeach</select></label>
                                    <label>Harga menu / panas (Rp)<input name="price" type="text" inputmode="numeric" data-price-format value="{{ number_format($product->price, 0, ',', '.') }}" required></label>
                                    <label data-cold-price-field @if ($product->category !== 'Minuman') hidden @endif>Harga dingin (Rp)<input name="cold_price" type="text" inputmode="numeric" data-price-format value="{{ $product->cold_price !== null ? number_format($product->cold_price, 0, ',', '.') : '' }}" placeholder="10.000" @required($product->category === 'Minuman')></label>
                                    <label>Ganti foto<input name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input></label>
                                    @if ($product->image_path)<img class="upload-preview" src="{{ asset('storage/'.$product->image_path) }}" alt="Foto {{ $product->name }}" data-current-image>@endif
                                    <img class="upload-preview" data-image-preview alt="Pratinjau foto baru" hidden>
                                    <label>Deskripsi<input name="description" value="{{ $product->description }}" maxlength="500"></label>
                                    <label>Status<select name="is_available"><option value="1" @selected($product->is_available)>Tersedia</option><option value="0" @selected(!$product->is_available)>Habis</option></select></label>
                                    <div class="dialog-actions"><button type="submit">Simpan perubahan</button>
                                </form>
                                <form action="{{ route('admin.products.delete', $product) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                    @csrf @method('DELETE')
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                                    </div>
                                </div>
                            </dialog>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Belum ada menu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $products->links() }}</div>
    </section>
    </div>
    <script>
        document.querySelectorAll('[data-category-select]').forEach(select => {
            const coldPriceField = select.closest('form').querySelector('[data-cold-price-field]');
            const coldPriceInput = coldPriceField.querySelector('input');
            const updateColdPriceVisibility = () => {
                const isDrink = select.value === 'Minuman';
                coldPriceField.hidden = !isDrink;
                coldPriceInput.required = isDrink;
            };
            select.addEventListener('change', updateColdPriceVisibility);
            updateColdPriceVisibility();
        });

        async function compressImageIfNeeded(file) {
            const maxBytes = 1400 * 1024;
            if (!file || file.size <= maxBytes || typeof DataTransfer === 'undefined') {
                return file;
            }

            const bitmap = await new Promise((resolve, reject) => {
                const img = new Image();
                const objectUrl = URL.createObjectURL(file);
                img.onload = () => {
                    URL.revokeObjectURL(objectUrl);
                    resolve(img);
                };
                img.onerror = (err) => {
                    URL.revokeObjectURL(objectUrl);
                    reject(err);
                };
                img.src = objectUrl;
            });

            const maxDim = 1200;
            const scale = Math.min(1, maxDim / Math.max(bitmap.width, bitmap.height));
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, Math.round(bitmap.width * scale));
            canvas.height = Math.max(1, Math.round(bitmap.height * scale));
            const ctx = canvas.getContext('2d');
            ctx.drawImage(bitmap, 0, 0, canvas.width, canvas.height);

            let quality = 0.85;
            let blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
            while (blob && blob.size > maxBytes && quality > 0.45) {
                quality -= 0.15;
                blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
            }

            if (!blob || blob.size >= file.size) {
                return file;
            }

            const baseName = file.name.replace(/\.[^.]+$/, '') || 'menu';
            return new File([blob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
        }

        document.querySelectorAll('[data-image-input]').forEach(input => {
            input.addEventListener('change', async () => {
                const preview = input.parentElement.querySelector('[data-image-preview]');
                const form = input.closest('form');
                const submitButton = form ? form.querySelector('button[type="submit"]') : null;
                let file = input.files[0];

                if (!file) {
                    if (preview) {
                        preview.hidden = true;
                        preview.removeAttribute('src');
                    }
                    return;
                }

                if (preview) {
                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                }

                if (file.size > 1400 * 1024) {
                    if (submitButton) submitButton.disabled = true;
                    try {
                        const compressed = await compressImageIfNeeded(file);
                        if (compressed !== file) {
                            const dt = new DataTransfer();
                            dt.items.add(compressed);
                            input.files = dt.files;
                            file = compressed;
                        }
                    } catch (_) {
                        // Keep original file if browser canvas compression fails.
                    } finally {
                        if (submitButton) submitButton.disabled = false;
                    }
                }
            });
        });

        document.querySelectorAll('.menu-page form[enctype="multipart/form-data"]').forEach(form => {
            form.addEventListener('submit', () => {
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Menyimpan...';
                }
            });
        });

        document.querySelectorAll('[data-price-format]').forEach(input => {
            input.addEventListener('input', () => {
                const digits = input.value.replace(/\D/g, '');
                input.value = digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
            });
        });
    </script>
@endsection