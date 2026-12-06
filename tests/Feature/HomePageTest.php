<?php

use App\Models\Idea;
use App\Models\Product;
use App\Models\Seller;
use Inertia\Testing\AssertableInertia as Assert;

test('the home page renders curated products, ideas and sellers', function () {
    $seller = Seller::factory()->verified()->create();
    $product = Product::factory()->featured()->for($seller)->create();
    $idea = Idea::factory()->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('home')
            ->has('featuredProducts', 1)
            ->where('featuredProducts.0.id', $product->id)
            ->has('ideas', 1)
            ->where('ideas.0.id', $idea->id)
            ->has('sellers', 1)
            ->where('sellers.0.id', $seller->id));
});

test('the about page renders the community statistics', function () {
    $seller = Seller::factory()->create();
    Product::factory()->for($seller)->create();

    $this->get(route('about'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('about')
            ->where('stats.products', 1)
            ->where('stats.sellers', 1));
});
