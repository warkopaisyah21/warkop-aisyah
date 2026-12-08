<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    public function home()
    {
        $tableNumber = session('table_number', '01');

        return view('pelanggan.beranda', compact('tableNumber'));
    }

    public function enterTable(string $table)
    {
        abort_unless(preg_match('/^\d{1,2}$/', $table) === 1, 404);
        session(['table_number' => str_pad($table, 2, '0', STR_PAD_LEFT)]);

        return redirect()->route('menu')->with('table_scanned', true);
    }

    public function menu()
    {
        $products = Product::where('is_available', true)->orderBy('category')->orderBy('name')->get();
        $categories = $products->pluck('category')->unique()->values();

        return view('pelanggan.menu', compact('products', 'categories'));
    }

    public function addToCart(Request $request, Product $product)
    {
        abort_unless($product->is_available, 404);

        $data = $request->validate([
            'temperature' => [Rule::requiredIf($product->category === 'Minuman'), 'nullable', Rule::in(['hot', 'cold'])],
        ]);
        $temperature = $data['temperature'] ?? null;
        $cart = $this->cartQuantities();
        $cartKey = $this->cartKey($product->id, $temperature);
        if ($product->category === 'Minuman' && $temperature === 'hot' && isset($cart[$product->id])) {
            $cart[$cartKey] = $cart[$product->id];
            unset($cart[$product->id]);
        }
        $cart[$cartKey] = min(99, ($cart[$cartKey] ?? 0) + 1);
        session(['keranjang' => $cart]);

        $added = [
            'name' => $product->name,
            'image_path' => $product->image_path,
            'emoji' => $product->emoji,
            'temperature' => $temperature,
            'price' => $product->priceFor($temperature),
            'cart_count' => array_sum($cart),
        ];
        $added['quantity'] = $cart[$cartKey];

        return $request->expectsJson()
            ? response()->json($added)
            : back()->with('cart_added', $added);
    }

    public function cart()
    {
        $cart = $this->cartQuantities();
        $products = Product::whereIn('id', $this->cartProductIds($cart))->get()->keyBy('id');
        $items = $this->cartItems($cart, $products);
        $total = $items->sum(fn ($item) => $item['price'] * $item['jumlah']);

        return view('pelanggan.keranjang', compact('items', 'total'));
    }

    public function updateCart(Request $request, string $cartItem)
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = $this->cartQuantities();
        abort_unless(array_key_exists($cartItem, $cart), 404);
        $cart[$cartItem] = $data['jumlah'];
        session(['keranjang' => $cart]);

        return redirect()->route('cart.index');
    }

    public function removeFromCart(string $cartItem)
    {
        $cart = $this->cartQuantities();
        abort_unless(array_key_exists($cartItem, $cart), 404);
        unset($cart[$cartItem]);
        session(['keranjang' => $cart]);

        return redirect()->route('cart.index');
    }

    public function checkout()
    {
        $cart = $this->cartQuantities();
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Keranjang masih kosong.');
        }

        $products = Product::whereIn('id', $this->cartProductIds($cart))->where('is_available', true)->get()->keyBy('id');
        if ($products->count() !== count($this->cartProductIds($cart))) {
            return redirect()->route('menu')->with('error', 'Menu di keranjang sudah tidak tersedia.');
        }
        $items = $this->cartItems($cart, $products);
        if ($items->count() !== count($cart)) {
            return redirect()->route('menu')->with('error', 'Pilihan suhu minuman tidak valid. Silakan pilih ulang dari menu.');
        }
        $total = $items->sum(fn ($item) => $item['price'] * $item['jumlah']);

        $tableNumber = session('table_number');

        return view('pelanggan.checkout', compact('items', 'total', 'tableNumber'));
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'table_number' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cash,qris'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        $data['table_number'] = filled($data['table_number'] ?? null)
            ? $data['table_number']
            : session('table_number');
        $cart = $this->cartQuantities();
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($cart, $data) {
            $products = Product::whereIn('id', $this->cartProductIds($cart))
                ->where('is_available', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($this->cartProductIds($cart))) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada menu yang sudah tidak tersedia. Silakan periksa keranjang.',
                ]);
            }

            $items = $this->cartItems($cart, $products);
            if ($items->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Pilihan suhu minuman tidak valid. Silakan periksa keranjang.',
                ]);
            }
            $total = $items->sum(fn ($item) => $item['price'] * $item['jumlah']);
            $order = Order::create([
                'order_number' => 'WA-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'customer_name' => $data['customer_name'] ?? null,
                'table_number' => $data['table_number'] ?? session('table_number'),
                'payment_method' => $data['payment_method'],
                'total' => $total,
                'notes' => $data['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            foreach ($items as $item) {
                $product = $item['produk'];
                $quantity = $item['jumlah'];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'temperature' => $item['temperature'],
                    'price' => $item['price'],
                    'quantity' => $quantity,
                    'subtotal' => $item['price'] * $quantity,
                ]);
            }

            return $order;
        });

        session()->forget('keranjang');
        session(['last_order_number' => $order->order_number]);

        return redirect()->route('orders.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber)
    {
        abort_unless(session('last_order_number') === $orderNumber || auth()->user()?->role === 'admin', 404);
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('pelanggan.pesanan', compact('order'));
    }

    public function status()
    {
        $orderNumber = session('last_order_number');

        return $orderNumber
            ? redirect()->route('orders.confirmation', $orderNumber)
            : redirect()->route('menu')->with('error', 'Belum ada pesanan yang dapat dilacak.');
    }

    private function cartQuantities(): array
    {
        $sessionCart = session('keranjang', []);
        $cart = [];

        foreach ($sessionCart as $id => $quantity) {
            $temperature = null;
            if (is_array($quantity)) {
                $temperature = $quantity['temperature'] ?? null;
                $quantity = $quantity['jumlah'] ?? 1;
            }

            if (! is_numeric($quantity) || (int) $quantity < 1) {
                continue;
            }

            if (! preg_match('/^\d+(?::(?:hot|cold))?$/', (string) $id) || ($temperature !== null && ! in_array($temperature, ['hot', 'cold'], true))) {
                continue;
            }

            $cartKey = $temperature === null ? (string) $id : $this->cartKey($this->cartProductId((string) $id), $temperature);
            $cart[$cartKey] = min(99, ($cart[$cartKey] ?? 0) + (int) $quantity);
        }

        return $cart;
    }

    private function cartKey(int $productId, ?string $temperature): string
    {
        return $temperature ? $productId.':'.$temperature : (string) $productId;
    }

    private function cartProductId(string|int $cartKey): int
    {
        return (int) explode(':', (string) $cartKey, 2)[0];
    }

    private function cartTemperature(string|int $cartKey): ?string
    {
        $parts = explode(':', (string) $cartKey, 2);

        return $parts[1] ?? null;
    }

    private function cartProductIds(array $cart): array
    {
        return array_values(array_unique(array_map(
            fn ($cartKey) => $this->cartProductId($cartKey),
            array_keys($cart)
        )));
    }

    private function cartItems(array $cart, $products)
    {
        return collect($cart)->map(function ($quantity, $cartKey) use ($products) {
            $product = $products->get($this->cartProductId($cartKey));
            if (! $product) {
                return null;
            }

            $temperature = $this->cartTemperature($cartKey);
            if ($product->category === 'Minuman' && $temperature === null) {
                $temperature = 'hot';
            }
            if (($product->category === 'Minuman') !== ($temperature !== null)) {
                return null;
            }

            return [
                'produk' => $product,
                'jumlah' => $quantity,
                'temperature' => $temperature,
                'price' => $product->priceFor($temperature),
            ];
        })->filter();
    }
}