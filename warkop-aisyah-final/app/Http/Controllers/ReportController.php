<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Build the shared report data from the validated date range.
     */
    private function buildReport(string $from, string $to): array
    {
        $orders = Order::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->where('status', '!=', 'cancelled');

        $paidOrders = Order::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');

        $summary = [
            'revenue' => (clone $paidOrders)->sum('total'),
            'orders'  => (clone $orders)->count(),
            'unpaid'  => (clone $orders)->where('payment_status', 'unpaid')->sum('total'),
        ];

        $daily = (clone $paidOrders)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as count, SUM(total) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('day')
            ->get();

        $topProducts = OrderItem::query()
            ->selectRaw('product_name, SUM(quantity) as quantity, SUM(subtotal) as revenue')
            ->whereHas('order', fn ($query) => $query
                ->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
                ->where('payment_status', 'paid')
                ->where('status', '!=', 'cancelled'))
            ->groupBy('product_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        return compact('summary', 'daily', 'topProducts');
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $filters['from'] ?? now()->startOfMonth()->toDateString();
        $to   = $filters['to']   ?? now()->toDateString();

        ['summary' => $summary, 'daily' => $daily, 'topProducts' => $topProducts] = $this->buildReport($from, $to);

        return view('admin.report', compact('from', 'to', 'summary', 'daily', 'topProducts'));
    }

    /**
     * Export daily report as CSV download.
     * UTF-8 BOM is prepended so Excel opens it correctly.
     */
    public function exportCsv(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $filters['from'] ?? now()->startOfMonth()->toDateString();
        $to   = $filters['to']   ?? now()->toDateString();

        ['summary' => $summary, 'daily' => $daily, 'topProducts' => $topProducts] = $this->buildReport($from, $to);

        $filename = 'laporan-warkop-'.$from.'-sd-'.$to.'.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($from, $to, $summary, $daily, $topProducts) {
            $handle = fopen('php://output', 'w');
            // BOM agar Excel bisa baca UTF-8 dengan benar
            fputs($handle, "\xEF\xBB\xBF");

            // === RINGKASAN ===
            fputcsv($handle, ['LAPORAN PENJUALAN WARKOP AISYAH']);
            fputcsv($handle, ['Periode', $from.' s/d '.$to]);
            fputcsv($handle, []);
            fputcsv($handle, ['RINGKASAN']);
            fputcsv($handle, ['Omzet Lunas (Rp)', $summary['revenue']]);
            fputcsv($handle, ['Total Pesanan', $summary['orders']]);
            fputcsv($handle, ['Belum Dibayar (Rp)', $summary['unpaid']]);
            fputcsv($handle, []);

            // === PENJUALAN HARIAN ===
            fputcsv($handle, ['PENJUALAN HARIAN']);
            fputcsv($handle, ['Tanggal', 'Transaksi Lunas', 'Total Penjualan (Rp)']);
            foreach ($daily as $day) {
                fputcsv($handle, [$day->day, $day->count, $day->total]);
            }
            fputcsv($handle, []);

            // === MENU TERLARIS ===
            fputcsv($handle, ['MENU TERLARIS']);
            fputcsv($handle, ['Peringkat', 'Nama Menu', 'Terjual', 'Nilai Penjualan (Rp)']);
            foreach ($topProducts as $index => $product) {
                fputcsv($handle, [$index + 1, $product->product_name, $product->quantity, $product->revenue]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
