<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * Show the product catalog with search, category and sort filters.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'q' => $request->string('q')->trim()->toString(),
            'kategori' => $request->string('kategori')->toString(),
            'urutkan' => $request->string('urutkan', 'terbaru')->toString(),
        ];

        $products = Product::query()
            ->with(['seller', 'category'])
            ->search($filters['q'])
            ->inCategory($filters['kategori'])
            ->sorted($filters['urutkan'])
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('products/Index', [
            'products' => $products,
            'categories' => Category::query()->withCount('products')->orderBy('id')->get(),
            'filters' => $filters,
            'resultCount' => $products->total(),
        ]);
    }

    /**
     * Show a single product with its seller and related products.
     */
    public function show(Product $product): Response
    {
        $product->load(['seller', 'category']);

        $related = Product::query()
            ->with(['seller', 'category'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        $fromSeller = Product::query()
            ->with(['seller', 'category'])
            ->where('seller_id', $product->seller_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(3)
            ->get();

        return Inertia::render('products/Show', [
            'product' => $product,
            'related' => $related,
            'fromSeller' => $fromSeller,
            'whatsappUrl' => $product->seller->whatsappUrl(
                "Halo {$product->seller->name}, saya tertarik dengan {$product->name} di UMKM Kreatif."
            ),
        ]);
    }
}
