<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\MyProductController;
use App\Http\Controllers\MySellerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use App\Models\Idea;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', HomeController::class)->name('home');

Route::get('produk', [ProductController::class, 'index'])->name('products.index');
Route::get('produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('favorites', [FavoriteController::class, 'index'])->middleware('auth')->name('favorites.index');
Route::post('produk/{product}/favorit', [FavoriteController::class, 'toggle'])->middleware('auth')->name('products.favorite');

Route::get('ide', [IdeaController::class, 'index'])->name('ideas.index');
Route::get('ide/buat', [IdeaController::class, 'create'])->middleware('auth')->name('ideas.create');
Route::post('ide', [IdeaController::class, 'store'])->middleware(['auth', 'throttle:10,1'])->name('ideas.store');
Route::get('ide/{idea:slug}/edit', [IdeaController::class, 'edit'])->middleware('auth')->name('ideas.edit');
Route::put('ide/{idea:slug}', [IdeaController::class, 'update'])->middleware('auth')->name('ideas.update');
Route::delete('ide/{idea:slug}', [IdeaController::class, 'destroy'])->middleware('auth')->name('ideas.destroy');
Route::get('ide/{idea:slug}', [IdeaController::class, 'show'])->name('ideas.show');
Route::post('ide/{idea:slug}/suka', [IdeaController::class, 'like'])
    ->middleware(['throttle:30,1'])
    ->name('ideas.like');

Route::post('produk/{product}/ulasan', [ReviewController::class, 'store'])->middleware(['auth', 'throttle:6,1'])->name('products.reviews.store');

Route::get('umkm', [SellerController::class, 'index'])->name('sellers.index');
Route::get('umkm/{seller:slug}', [SellerController::class, 'show'])->name('sellers.show');

Route::middleware(['auth'])->group(function (): void {
    Route::get('toko-saya', [MySellerController::class, 'edit'])->name('my-seller.edit');
    Route::post('toko-saya', [MySellerController::class, 'store'])->name('my-seller.store');
    Route::put('toko-saya', [MySellerController::class, 'update'])->name('my-seller.update');
    Route::delete('toko-saya', [MySellerController::class, 'destroy'])->name('my-seller.destroy');

    Route::get('produk-saya', [MyProductController::class, 'index'])->name('my-products.index');
    Route::post('produk-saya', [MyProductController::class, 'store'])->name('my-products.store');
    Route::patch('produk-saya/{product}', [MyProductController::class, 'update'])->name('my-products.update');
    Route::delete('produk-saya/{product}', [MyProductController::class, 'destroy'])->name('my-products.destroy');
});

Route::get('tentang', AboutController::class)->name('about');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        $user = request()->user();

        return Inertia::render('Dashboard', [
            'stats' => [
                'favorites' => $user->favoriteProducts()->count(),
                'myProducts' => $user->seller?->products()->count() ?? 0,
                'publishedIdeas' => Idea::query()->where('author_name', $user->name)->count(),
                'totalIdeas' => Idea::query()->published()->count(),
            ],
            'mySeller' => $user->seller ? [
                'name' => $user->seller->name,
                'slug' => $user->seller->slug,
                'city' => $user->seller->city,
                'products_count' => $user->seller->products()->count(),
            ] : null,
            'recentFavorites' => $user->favoriteProducts()
                ->latest('product_user.created_at')
                ->limit(3)
                ->get(['products.id', 'products.name', 'products.slug', 'products.image', 'products.price'])
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'image' => $p->image,
                    'price' => (int) $p->price,
                ])->values(),
            'latestIdeas' => Idea::query()->published()->latest('published_at')->limit(3)
                ->get(['id', 'title', 'slug', 'cover', 'category', 'read_minutes', 'published_at'])
                ->map(fn ($idea) => [
                    'id' => $idea->id,
                    'title' => $idea->title,
                    'slug' => $idea->slug,
                    'cover' => $idea->cover,
                    'category' => $idea->category,
                    'read_minutes' => $idea->read_minutes,
                    'published_at' => $idea->published_at?->toDateString(),
                ])->values(),
        ]);
    })->name('dashboard');
});

require __DIR__.'/settings.php';
