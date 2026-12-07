<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdeaRequest;
use App\Models\Idea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class IdeaController extends Controller
{
    /**
     * Show the community idea journal.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'q' => $request->string('q')->trim()->toString(),
            'topik' => $request->string('topik')->toString(),
        ];

        $query = Idea::query()->published()->search($filters['q']);

        if ($filters['topik'] !== '') {
            $query->where('topic', $filters['topik']);
        }

        $ideas = $query
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();

        $featured = Idea::query()
            ->published()
            ->featured()
            ->orderByDesc('published_at')
            ->first();

        return Inertia::render('ideas/Index', [
            'ideas' => $ideas,
            'featured' => $featured,
            'topics' => Idea::query()->published()->distinct()->orderBy('topic')->pluck('topic'),
            'filters' => $filters,
            'stats' => [
                'ideas' => Idea::query()->published()->count(),
                'writers' => Idea::query()->published()->distinct()->count('author_name'),
            ],
        ]);
    }

    /**
     * Show a single community idea.
     */
    public function show(Request $request, Idea $idea): Response
    {
        abort_unless($idea->published_at !== null, 404);

        $related = Idea::query()
            ->published()
            ->where('topic', $idea->topic)
            ->whereKeyNot($idea->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $likedIds = $request->session()->get('liked_ideas', []);

        return Inertia::render('ideas/Show', [
            'idea' => $idea,
            'paragraphs' => $idea->paragraphs(),
            'related' => $related,
            'isLiked' => in_array($idea->id, $likedIds, true),
            'canManage' => $request->user() && $request->user()->id === $idea->user_id,
        ]);
    }

    /**
     * Show the idea submission form.
     */
    public function create(): Response
    {
        return Inertia::render('ideas/Create', [
            'topics' => Idea::query()->published()->distinct()->orderBy('topic')->pluck('topic'),
            'covers' => Idea::COVER_PRESETS,
        ]);
    }

    /**
     * Store a community idea submitted by an authenticated member.
     */
    public function store(IdeaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $idea = Idea::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'topic' => $validated['topic'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'cover' => $this->resolveCover($request),
            'author_name' => $user->name,
            'author_role' => 'Anggota komunitas',
            'read_minutes' => max(1, (int) ceil(str_word_count($validated['content']) / 200)),
            'published_at' => now(),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Ide kamu sudah terbit. Terima kasih sudah berbagi!',
        ]);

        return to_route('ideas.show', $idea);
    }

    /**
     * Show the edit form for an idea owned by the current user.
     */
    public function edit(Request $request, Idea $idea): Response
    {
        $this->authorizeOwner($request, $idea);

        return Inertia::render('ideas/Edit', [
            'idea' => $idea,
            'topics' => Idea::query()->published()->distinct()->orderBy('topic')->pluck('topic'),
            'covers' => Idea::COVER_PRESETS,
        ]);
    }

    /**
     * Update an idea owned by the current user.
     */
    public function update(IdeaRequest $request, Idea $idea): RedirectResponse
    {
        $this->authorizeOwner($request, $idea);
        $validated = $request->validated();

        $idea->update([
            'title' => $validated['title'],
            'slug' => $idea->title === $validated['title'] ? $idea->slug : $this->uniqueSlug($validated['title'], $idea->id),
            'topic' => $validated['topic'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'cover' => $this->resolveCover($request, $idea),
            'read_minutes' => max(1, (int) ceil(str_word_count($validated['content']) / 200)),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Ide berhasil diperbarui.',
        ]);

        return to_route('ideas.show', $idea);
    }

    /**
     * Delete an idea owned by the current user.
     */
    public function destroy(Request $request, Idea $idea): RedirectResponse
    {
        $this->authorizeOwner($request, $idea);
        $this->deleteStoredCover($idea->cover);
        $idea->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Ide berhasil dihapus.',
        ]);

        return to_route('ideas.index');
    }

    /**
     * Toggle a like for an idea within the current session.
     */
    public function like(Request $request, Idea $idea): RedirectResponse
    {
        /** @var array<int, int> $likedIds */
        $likedIds = $request->session()->get('liked_ideas', []);
        $isLiked = in_array($idea->id, $likedIds, true);

        if ($isLiked) {
            $idea->decrement('likes');
            $likedIds = array_values(array_diff($likedIds, [$idea->id]));
        } else {
            $idea->increment('likes');
            $likedIds[] = $idea->id;
        }

        Session::put('liked_ideas', $likedIds);

        return back();
    }

    private function authorizeOwner(Request $request, Idea $idea): void
    {
        abort_unless($request->user() && $request->user()->id === $idea->user_id, 403);
    }

    private function resolveCover(Request $request, ?Idea $idea = null): string
    {
        if ($request->hasFile('cover_upload')) {
            if ($idea) {
                $this->deleteStoredCover($idea->cover);
            }

            return '/storage/'.$request->file('cover_upload')->store('ideas', 'public');
        }

        $url = trim((string) ($request->input('cover_url') ?: $request->input('cover') ?: ''));

        return $url !== '' ? $url : ($idea?->cover ?? Idea::COVER_PRESETS[0]);
    }

    private function deleteStoredCover(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, '/storage/ideas/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $suffix = 2;

        while (Idea::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$original}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
