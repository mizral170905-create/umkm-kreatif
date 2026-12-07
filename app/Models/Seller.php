<?php

namespace App\Models;

use Database\Factories\SellerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $city
 * @property string $province
 * @property string $tagline
 * @property string $story
 * @property string|null $phone
 * @property string|null $instagram
 * @property bool $is_verified
 * @property int $followers
 * @property Carbon|null $joined_at
 * @property-read int $products_count
 * @property-read string $initials
 */
#[Fillable(['user_id', 'name', 'slug', 'city', 'province', 'tagline', 'story', 'phone', 'instagram', 'is_verified', 'followers', 'joined_at'])]
class Seller extends Model
{
    /** @use HasFactory<SellerFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'followers' => 'integer',
            'joined_at' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @param  Builder<Seller>  $query
     */
    public function scopeVerified(Builder $query): void
    {
        $query->where('is_verified', true);
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];

        return collect($words)
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        $phone = preg_replace('/\D/', '', $this->phone);
        $phone = str_starts_with((string) $phone, '0') ? '62'.substr((string) $phone, 1) : $phone;

        return 'https://wa.me/'.$phone.($message ? '?text='.rawurlencode($message) : '');
    }
}
