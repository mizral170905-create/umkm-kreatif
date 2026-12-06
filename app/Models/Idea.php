<?php

namespace App\Models;

use Database\Factories\IdeaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property string $slug
 * @property string $topic
 * @property string $excerpt
 * @property string $content
 * @property string $cover
 * @property string $author_name
 * @property string $author_role
 * @property int $read_minutes
 * @property int $likes
 * @property bool $is_featured
 * @property Carbon|null $published_at
 * @property-read User|null $user
 */
#[Fillable([
    'user_id', 'title', 'slug', 'topic', 'excerpt', 'content', 'cover',
    'author_name', 'author_role', 'read_minutes', 'likes', 'is_featured', 'published_at',
])]
class Idea extends Model
{
    /** @use HasFactory<IdeaFactory> */
    use HasFactory;

    /**
     * Cover presets available to community writers.
     *
     * @var array<int, string>
     */
    public const COVER_PRESETS = [
        '/images/idea-photography.svg',
        '/images/idea-packaging.svg',
        '/images/idea-story.svg',
        '/images/idea-pricing.svg',
        '/images/idea-instagram.svg',
        '/images/idea-weaving.svg',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'likes' => 'integer',
            'read_minutes' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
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
     * @return array<int, string>
     */
    public function paragraphs(): array
    {
        return collect(preg_split('/\R{2,}/', $this->content) ?: [])
            ->map(fn (string $paragraph): string => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  Builder<Idea>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /**
     * @param  Builder<Idea>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<Idea>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->where('title', 'like', "%{$term}%")
                ->orWhere('excerpt', 'like', "%{$term}%")
                ->orWhere('content', 'like', "%{$term}%")
                ->orWhere('author_name', 'like', "%{$term}%");
        });
    }
}
