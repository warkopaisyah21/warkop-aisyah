<?php

namespace App\Http\Controllers;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TableQrController extends Controller
{
    /**
     * Resolve base URL untuk QR code.
     *
     * Jika QR_BASE_URL di .env diset secara eksplisit, pakai itu.
     * Jika kosong/tidak diset, otomatis deteksi dari request yang masuk.
     *
     * Cara pakai WiFi (auto-detect):
     * 1. Kosongkan QR_BASE_URL di .env (atau hapus baris-nya)
     * 2. Jalankan: php artisan serve --host=0.0.0.0 --port=8000
     * 3. Akses halaman admin via IP LAN: http://<IP-WiFi-komputer>:8000/admin/qr-meja
     * 4. QR otomatis pakai IP + port yang sama → bisa dipindai dari HP di jaringan yang sama.
     */
    private function resolveBaseUrl(Request $request): string
    {
        $configured = trim((string) env('QR_BASE_URL', ''));

        // Pakai QR_BASE_URL hanya jika benar-benar diisi di .env
        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        // Auto-detect: gunakan scheme + host (termasuk port) dari request yang masuk.
        // Ini bekerja sempurna saat diakses via IP WiFi lokal.
        return $request->getScheme().'://'.$request->getHttpHost();
    }

    public function show(string $table, Request $request): Response
    {
        abort_unless(preg_match('/^\d{1,2}$/', $table) === 1, 404);
        $table       = str_pad($table, 2, '0', STR_PAD_LEFT);
        $baseUrl     = $this->resolveBaseUrl($request);
        $destination = $baseUrl.route('tables.enter', ['table' => $table], false);

        $result = (new Builder(
            writer: new SvgWriter(),
            data: $destination,
            size: 320,
            margin: 16,
        ))->build();

        return response($result->getString())
            ->header('Content-Type', $result->getMimeType())
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('X-Qr-Destination', $destination);
    }
}
