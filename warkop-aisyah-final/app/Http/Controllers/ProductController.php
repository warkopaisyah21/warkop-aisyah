<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $data = array_merge($data, $this->storeProductImage($request->file('image')));
        unset($data['image']);
        Product::create($data);
        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $previousImage = $product->image_path;
        if ($request->hasFile('image')) {
            $data = array_merge($data, $this->storeProductImage($request->file('image')));
        }
        unset($data['image']);
        $product->update($data);
        if (isset($data['image_path']) && $previousImage) {
            $this->deleteProductImage($previousImage);
        }
        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path) {
            $this->deleteProductImage($product->image_path);
        }
        $product->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Persist uploaded image data to the database and mirror it to the public disk when writable.
     */
    private function storeProductImage(UploadedFile $file): array
    {
        $contents = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }

        $imagePath = null;
        try {
            $imagePath = $file->store('products', 'public') ?: null;
        } catch (\Throwable) {
            // Read-only container filesystems still serve the image from image_data via /storage/products/{filename}.
        }

        if (! $imagePath) {
            $imagePath = 'products/'.Str::random(40).'.'.$extension;
        }

        return [
            'image_path' => $imagePath,
            'image_mime' => $mime,
            'image_data' => $contents !== false ? base64_encode($contents) : null,
        ];
    }

    private function deleteProductImage(string $path): void
    {
        try {
            Storage::disk('public')->delete($path);
        } catch (\Throwable) {
            // Ignore read-only filesystem errors during image cleanup.
        }
    }
}
