<?php

use App\Models\Product;
use App\Models\Seller;
use Inertia\Testing\AssertableInertia as Assert;

test('the directory lists umkm with their product count', function () {
    $seller = Seller::factory()->create();
    Product::factory()->for($seller)->create();

    $this->get(route('sellers.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('sellers/Index')
            ->has('sellers.data', 1)
            ->where('sellers.data.0.id', $seller->id)
            ->where('sellers.data.0.products_count', 1));
});

test('the directory searches umkm by city', function () {
    $matching = Seller::factory()->create(['city' => 'Cirebon']);
    Seller::factory()->create(['city' => 'Bandung']);

    $this->get(route('sellers.index', ['q' => 'Cirebon']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('sellers.data', 1)
            ->where('sellers.data.0.id', $matching->id));
});

test('the umkm profile lists its products', function () {
    $seller = Seller::factory()->create();
    $product = Product::factory()->for($seller)->create();

    $this->get(route('sellers.show', $seller))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('sellers/Show')
            ->where('seller.id', $seller->id)
            ->has('products.data', 1)
            ->where('products.data.0.id', $product->id)
            ->where('stats.sold', $product->sold_count));
});
