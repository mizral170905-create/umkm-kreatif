<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MyProductController extends Controller
{
    public function index(Request $request): Response
    {
        $seller = $request->user()->seller;
        $products = $seller
            ? $seller->products()->with('category')->latest()->get()
            : collect();

        return Inertia::render('my-products/Index', [
            'seller' => $seller,
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $seller = $request->user()->seller;
        if (! $seller) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Lengkapi profil UMKM dulu sebelum menambah produk.']);

            return to_route('my-seller.edit');
        }

        $data = $this->validated($request);
        $seller->products()->create([
            ...$data,
            'slug' => $this->uniqueSlug($data['name']),
            'rating' => 0,
            'reviews_count' => 0,
            'sold_count' => 0,
            'is_featured' => false,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Produk berhasil ditambahkan.']);

        return to_route('my-products.index');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $data = $this->validated($request, $product);
        $product->update($data);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Produk berhasil diperbarui.']);

        return back();
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $this->deleteStoredImage($product->image);
        $product->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Produk dihapus.']);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Product $product = null): array
    {
        $imageRule = $request->hasFile('image')
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072']
            : ['nullable', 'string', 'max:500'];

        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_price' => ['nullable', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'image' => $imageRule,
            'image_url' => ['nullable', 'string', 'max:500'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:40'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'description.min' => 'Deskripsi minimal 20 karakter.',
            'image.image' => 'File harus berupa gambar (JPG, PNG, atau WebP).',
            'image.max' => 'Ukuran gambar maksimal 3 MB.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
        ]);

        if ($request->hasFile('image')) {
            if ($product) {
                $this->deleteStoredImage($product->image);
            }
            $data['image'] = '/storage/'.$request->file('image')->store('products', 'public');
        } else {
            $url = trim((string) ($request->input('image_url') ?: $request->input('image') ?: ''));
            $data['image'] = $url !== '' ? $url : ($product?->image ?? '/images/product-fallback.jpg');
        }

        unset($data['image_url']);

        return $data;
    }

    private function authorizeOwner(Request $request, Product $product): void
    {
        $seller = $request->user()->seller;
        abort_unless($seller && $product->seller_id === $seller->id, 403);
    }

    private function deleteStoredImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, '/storage/products/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $n = 2;
        while (Product::query()->where('slug', $slug)->exists()) {
            $slug = "{$original}-{$n}";
            $n++;
        }

        return $slug;
    }
}
