<?php

use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('guest is redirected when deleting a seller', function (): void {
    $this->delete(route('my-seller.destroy'))->assertRedirect(route('login'));
});

test('user can delete their own seller and its products', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $seller = Seller::factory()->for($user)->create();
    $image = 'products/foto-produk.jpg';
    Storage::disk('public')->put($image, 'fake-image');

    $product = Product::factory()->for($seller)->create([
        'image' => '/storage/'.$image,
    ]);
    $otherProduct = Product::factory()->create();

    $response = $this->actingAs($user)->delete(route('my-seller.destroy'));

    $response->assertRedirect(route('my-seller.edit'));
    $this->assertDatabaseMissing('sellers', ['id' => $seller->id]);
    $this->assertDatabaseMissing('products', ['id' => $product->id]);
    $this->assertDatabaseHas('products', ['id' => $otherProduct->id]);
    Storage::disk('public')->assertMissing($image);
});

test('deleting seller does not affect another users seller', function (): void {
    $user = User::factory()->create();
    $otherSeller = Seller::factory()->create();

    $this->actingAs($user)
        ->delete(route('my-seller.destroy'))
        ->assertRedirect(route('my-seller.edit'));

    $this->assertDatabaseHas('sellers', ['id' => $otherSeller->id]);
});
