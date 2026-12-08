<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('category')->orderBy('name')->paginate(12);
        return view('admin.products', compact('products'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['image_path'] = $request->file('image')->store('products', 'public');
        unset($data['image']);
        Product::create($data);
        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $previousImage = $product->image_path;
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);
        $product->update($data);
        if (isset($data['image_path']) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }
        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }
}
