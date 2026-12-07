<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $seller_id
 * @property int $category_id
 * @property string $name
 * @property string $slug
 * @property int $price
 * @property int|null $compare_price
 * @property string $unit
 * @property string $description
 * @property string $image
 * @property string $rating
 * @property int $reviews_count
 * @property int $sold_count
 * @property int $stock
 * @property bool $is_featured
 * @property string|null $badge
 * @property-read Seller $seller
 * @property-read Category $category
 */
#[Fillable([
    'seller_id', 'category_id', 'name', 'slug', 'price', 'compare_price', 'unit',
    'description', 'image', 'rating', 'reviews_count', 'sold_count', 'stock',
    'is_featured', 'badge',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
            'rating' => 'decimal:1',
            'reviews_count' => 'integer',
            'sold_count' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Seller, $this>
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function favoredBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhereHas('seller', fn (Builder $seller) => $seller->where('name', 'like', "%{$term}%"))
                ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', "%{$term}%"));
        });
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeInCategory(Builder $query, ?string $slug): void
    {
        if (blank($slug)) {
            return;
        }

        $query->whereHas('category', fn (Builder $category) => $category->where('slug', $slug));
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeSorted(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            'populer' => $query->orderByDesc('sold_count')->orderByDesc('rating'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count'),
            default => $query->latest(),
        };
    }
}
