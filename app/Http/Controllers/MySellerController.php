<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MySellerController extends Controller
{
    public function edit(Request $request): Response
    {
        $seller = Seller::query()->where('user_id', $request->user()->id)->first();

        return Inertia::render('sellers/Manage', [
            'seller' => $seller,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $seller = Seller::query()->where('user_id', $request->user()->id)->first();

        if (! $seller) {
            Seller::create([
                ...$data,
                'user_id' => $request->user()->id,
                'slug' => $this->uniqueSlug($data['name']),
                'is_verified' => false,
                'followers' => 0,
                'joined_at' => now(),
            ]);
        } else {
            $seller->update($data);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profil UMKM berhasil disimpan.']);

        return to_route('my-seller.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        return $this->store($request);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $seller = Seller::query()->where('user_id', $request->user()->id)->first();

        if ($seller) {
            $seller->products()->each(function ($product): void {
                $this->deleteStoredImage($product->image);
            });
            $seller->delete();

            Inertia::flash('toast', ['type' => 'success', 'message' => 'Toko berhasil dihapus. Kamu bisa membuat toko baru sekarang.']);
        }

        return to_route('my-seller.edit');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:80'],
            'province' => ['required', 'string', 'max:80'],
            'tagline' => ['required', 'string', 'max:120'],
            'story' => ['required', 'string', 'min:20', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:50'],
        ], [
            'name.required' => 'Nama UMKM wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',
            'tagline.required' => 'Tagline singkat wajib diisi.',
            'story.required' => 'Ceritakan sedikit tentang UMKM kamu.',
            'story.min' => 'Cerita minimal 20 karakter.',
        ]);
    }

    private function deleteStoredImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, '/storage/products/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $suffix = 2;

        while (Seller::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$original}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
