<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $todayOrders = Order::whereDate('created_at', now()->toDateString())->where('status', '!=', 'cancelled');
        $summary = [
            'revenue' => (clone $todayOrders)->where('payment_status', 'paid')->sum('total'),
            'orders' => (clone $todayOrders)->count(),
            'products' => Product::where('is_available', true)->count(),
            'pending' => Order::whereIn('status', ['pending', 'preparing'])->count(),
        ];
        $latestOrders = Order::with('items')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('summary', 'latestOrders'));
    }

    public function products()
    {
        $products = Product::orderBy('category')->orderBy('name')->paginate(12);

        return view('admin.products', compact('products'));
    }

    public function tableQrs()
    {
        $tables = collect(range(1, 12))->map(fn ($number) => str_pad((string) $number, 2, '0', STR_PAD_LEFT));
        $qrBaseUrl = rtrim(config('app.qr_base_url'), '/');

        return view('admin.table-qrs', compact('tables', 'qrBaseUrl'));
    }

    public function pointOfSale()
    {
        $products = Product::where('is_available', true)->orderBy('category')->orderBy('name')->get();

        return view('admin.pos', compact('products'));
    }

    public function storePointOfSale(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'table_number' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', Rule::in(['cash', 'qris'])],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*.quantity' => ['required', 'integer', 'min:0', 'max:99'],
            'items.*.temperature' => ['nullable', Rule::in(['hot', 'cold'])],
        ]);
        $quantities = collect($data['items'])->map(fn ($item) => (int) $item['quantity'])->filter(fn ($quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Pilih setidaknya satu menu.']);
        }

        $order = DB::transaction(function () use ($data, $quantities) {
            $products = Product::whereIn('id', $quantities->keys())
                ->where('is_available', true)
                ->lockForUpdate()
                ->get();

            if ($products->count() !== $quantities->count()) {
                throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak tersedia.']);
            }

            $temperatures = [];
            foreach ($products as $product) {
                $temperature = $data['items'][$product->id]['temperature'] ?? null;
                if (($product->category === 'Minuman') !== ($temperature !== null)) {
                    throw ValidationException::withMessages(['items' => 'Pilih suhu untuk setiap minuman.']);
                }
                $temperatures[$product->id] = $temperature;
            }

            $total = $products->sum(fn ($product) => $product->priceFor($temperatures[$product->id]) * $quantities[$product->id]);
            $order = Order::create([
                'order_number' => 'WA-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'customer_name' => $data['customer_name'] ?? null,
                'table_number' => $data['table_number'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'paid_at' => $data['payment_status'] === 'paid' ? now() : null,
                'total' => $total,
                'notes' => $data['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            foreach ($products as $product) {
                $quantity = $quantities[$product->id];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'temperature' => $temperatures[$product->id],
                    'price' => $product->priceFor($temperatures[$product->id]),
                    'quantity' => $quantity,
                    'subtotal' => $product->priceFor($temperatures[$product->id]) * $quantity,
                ]);
            }

            return $order;
        });

        return redirect()->route('admin.orders')->with('success', 'Transaksi '.$order->order_number.' berhasil dibuat.');
    }

    public function storeProduct(Request $request)
    {
        $data = $this->validatedProduct($request, true);
        $data['image_path'] = $request->file('image')->store('products', 'public');
        Product::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $this->validatedProduct($request);
        $previousImage = $product->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        if (isset($data['image_path']) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function deleteProduct(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function orders(Request $request)
    {
        $request->validate(['status' => ['nullable', Rule::in(['pending', 'preparing', 'ready', 'completed', 'cancelled'])]]);
        $orders = Order::with('items')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders', compact('orders'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'preparing', 'ready', 'completed', 'cancelled'])],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid'])],
        ]);
        if ($data['payment_status'] === 'paid' && $order->payment_status !== 'paid') {
            $data['paid_at'] = now();
        } elseif ($data['payment_status'] === 'unpaid') {
            $data['paid_at'] = null;
        } elseif ($data['payment_status'] === 'paid' && ! $order->paid_at) {
            $data['paid_at'] = now();
        }

        $order->update($data);

        return back()->with('success', 'Pesanan '.$order->order_number.' diperbarui.');
    }

    public function deleteOrder(Order $order)
    {
        $orderNumber = $order->order_number;
        $order->delete();

        return back()->with('success', 'Pesanan '.$orderNumber.' dan rincian itemnya berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $filters['from'] ?? now()->startOfMonth()->toDateString();
        $to = $filters['to'] ?? now()->toDateString();
        $orders = Order::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->where('status', '!=', 'cancelled');
        $paidOrders = Order::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');
        $summary = [
            'revenue' => (clone $paidOrders)->sum('total'),
            'orders' => (clone $orders)->count(),
            'unpaid' => (clone $orders)->where('payment_status', 'unpaid')->sum('total'),
        ];
        $daily = (clone $paidOrders)->selectRaw('DATE(created_at) as day, COUNT(*) as count, SUM(total) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('day')
            ->get();
        $topProducts = OrderItem::query()
            ->selectRaw('product_name, SUM(quantity) as quantity, SUM(subtotal) as revenue')
            ->whereHas('order', fn ($query) => $query->whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])->where('payment_status', 'paid')->where('status', '!=', 'cancelled'))
            ->groupBy('product_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        return view('admin.report', compact('from', 'to', 'summary', 'daily', 'topProducts'));
    }

    private function validatedProduct(Request $request, bool $imageRequired = false): array
    {
        $price = (string) $request->input('price', '');

        if (! preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)$/', $price)) {
            throw ValidationException::withMessages(['price' => 'Masukkan harga dengan angka, contoh: 10.000.']);
        }

        $request->merge(['price' => str_replace('.', '', $price)]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['Minuman', 'Makanan'])],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'emoji' => ['nullable', 'string', 'max:12'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ]);

        unset($data['image']);

        return $data;
    }
}