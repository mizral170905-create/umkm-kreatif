<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SellerController extends Controller
{
    /**
     * Show the UMKM directory.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'q' => $request->string('q')->trim()->toString(),
            'kota' => $request->string('kota')->toString(),
        ];

        $sellers = Seller::query()
            ->withCount('products')
            ->when($filters['q'] !== '', function ($query) use ($filters): void {
                $query->where(function ($query) use ($filters): void {
                    $query->where('name', 'like', "%{$filters['q']}%")
                        ->orWhere('city', 'like', "%{$filters['q']}%")
                        ->orWhere('tagline', 'like', "%{$filters['q']}%");
                });
            })
            ->when($filters['kota'] !== '', fn ($query) => $query->where('city', $filters['kota']))
            ->orderByDesc('followers')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('sellers/Index', [
            'sellers' => $sellers,
            'cities' => Seller::query()->distinct()->orderBy('city')->pluck('city'),
            'filters' => $filters,
            'resultCount' => $sellers->total(),
        ]);
    }

    /**
     * Show a UMKM profile and its products.
     */
    public function show(Seller $seller): Response
    {
        $seller->loadCount('products');

        return Inertia::render('sellers/Show', [
            'seller' => $seller,
            'products' => $seller->products()
                ->with(['seller', 'category'])
                ->orderByDesc('sold_count')
                ->paginate(6)
                ->withQueryString(),
            'stats' => [
                'sold' => (int) $seller->products()->sum('sold_count'),
                'rating' => round((float) $seller->products()->avg('rating'), 1),
            ],
        ]);
    }
}
