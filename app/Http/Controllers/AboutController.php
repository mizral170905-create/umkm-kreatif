<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Idea;
use App\Models\Product;
use App\Models\Seller;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    /**
     * Show the story behind UMKM Kreatif.
     */
    public function __invoke(): Response
    {
        return Inertia::render('about', [
            'stats' => [
                'products' => Product::query()->count(),
                'sellers' => Seller::query()->count(),
                'ideas' => Idea::query()->published()->count(),
                'cities' => Seller::query()->distinct()->count('city'),
            ],
            'categories' => Category::query()->withCount('products')->orderBy('id')->get(),
            'sellers' => Seller::query()
                ->withCount('products')
                ->verified()
                ->orderByDesc('followers')
                ->take(3)
                ->get(),
        ]);
    }
}
