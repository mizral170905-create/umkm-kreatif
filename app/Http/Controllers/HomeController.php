<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Idea;
use App\Models\Product;
use App\Models\Seller;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Show the UMKM Kreatif landing page.
     */
    public function __invoke(): Response
    {
        return Inertia::render('home', [
            'categories' => Category::query()
                ->withCount('products')
                ->orderBy('id')
                ->get(),
            'featuredProducts' => Product::query()
                ->with(['seller', 'category'])
                ->featured()
                ->latest()
                ->take(6)
                ->get(),
            'ideas' => Idea::query()
                ->published()
                ->orderByDesc('published_at')
                ->take(3)
                ->get(),
            'sellers' => Seller::query()
                ->withCount('products')
                ->verified()
                ->orderByDesc('followers')
                ->take(4)
                ->get(),
            'stats' => [
                'products' => Product::query()->count(),
                'sellers' => Seller::query()->count(),
                'ideas' => Idea::query()->published()->count(),
                'cities' => Seller::query()->distinct()->count('city'),
            ],
        ]);
    }
}
