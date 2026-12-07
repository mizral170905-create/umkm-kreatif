<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteController extends Controller
{
    public function index(Request $request): Response
    {
        $products = $request->user()
            ->favoriteProducts()
            ->with(['seller', 'category'])
            ->latest('product_user.created_at')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('favorites/Index', [
            'products' => $products,
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $user = $request->user();
        $attached = $user->favoriteProducts()->where('product_id', $product->id)->exists();

        if ($attached) {
            $user->favoriteProducts()->detach($product->id);
            $message = 'Produk dihapus dari favorit.';
        } else {
            $user->favoriteProducts()->attach($product->id);
            $message = 'Produk disimpan ke favorit.';
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back();
    }
}
