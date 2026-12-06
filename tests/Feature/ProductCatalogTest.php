<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use Inertia\Testing\AssertableInertia as Assert;

test('the catalog lists products with their seller and category', function () {
    $product = Product::factory()->create();

    $this->get(route('products.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('products/Index')
            ->has('products.data', 1)
            ->where('products.data.0.id', $product->id)
            ->where('products.data.0.seller.id', $product->seller_id)
            ->where('products.data.0.category.id', $product->category_id)
            ->where('resultCount', 1));
});

test('the catalog filters products by search term', function () {
    $matching = Product::factory()->create(['name' => 'Kopi Arabika Gayo']);
    Product::factory()->create(['name' => 'Tas Rotan Bulat']);

    $this->get(route('products.index', ['q' => 'Kopi Arabika']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $matching->id));
});

test('the catalog filters products by category slug', function () {
    $category = Category::factory()->create(['name' => 'Kuliner', 'slug' => 'kuliner']);
    $matching = Product::factory()->for($category)->create();
    Product::factory()->create();

    $this->get(route('products.index', ['kategori' => 'kuliner']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $matching->id));
});

test('the catalog sorts products by lowest price first', function () {
    $cheapest = Product::factory()->create(['price' => 50000]);
    Product::factory()->create(['price' => 200000]);

    $this->get(route('products.index', ['urutkan' => 'termurah']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('products.data.0.id', $cheapest->id));
});

test('the product page shows its seller and whatsapp contact', function () {
    $seller = Seller::factory()->create(['name' => 'Batik Sekar Arum', 'phone' => '081234567890']);
    $product = Product::factory()->for($seller)->create(['name' => 'Tas Batik Kawung']);

    $message = "Halo {$seller->name}, saya tertarik dengan {$product->name} di UMKM Kreatif.";

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('products/Show')
            ->where('product.id', $product->id)
            ->where('product.seller.id', $seller->id)
            ->where('whatsappUrl', 'https://wa.me/6281234567890?text='.rawurlencode($message)));
});
