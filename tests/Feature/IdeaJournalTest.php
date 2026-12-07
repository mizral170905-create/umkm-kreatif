<?php

use App\Models\Idea;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the journal lists only published ideas', function () {
    $published = Idea::factory()->create();
    Idea::factory()->draft()->create();

    $this->get(route('ideas.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ideas/Index')
            ->has('ideas.data', 1)
            ->where('ideas.data.0.id', $published->id)
            ->where('stats.ideas', 1));
});

test('the journal filters ideas by topic', function () {
    $matching = Idea::factory()->create(['topic' => 'Fotografi']);
    Idea::factory()->create(['topic' => 'Kemasan']);

    $this->get(route('ideas.index', ['topik' => 'Fotografi']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('ideas.data', 1)
            ->where('ideas.data.0.id', $matching->id));
});

test('a draft idea is not publicly visible', function () {
    $draft = Idea::factory()->draft()->create();

    $this->get(route('ideas.show', $draft))->assertNotFound();
});

test('guests are redirected to login before submitting an idea', function () {
    $this->get(route('ideas.create'))->assertRedirect(route('login'));
    $this->post(route('ideas.store'))->assertRedirect(route('login'));
});

test('an idea submission requires complete valid content', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('ideas.store'), [])
        ->assertSessionHasErrors([
            'title' => 'Judul ide wajib diisi.',
            'content' => 'Isi ide belum ditulis.',
        ]);
});

test('an idea submission can use a custom cover url', function () {
    $user = User::factory()->create(['name' => 'Sari Wulandari']);

    $response = $this->actingAs($user)->post(route('ideas.store'), [
        'title' => 'Menjaga Kualitas Kopi Rumahan',
        'topic' => 'Bisnis',
        'excerpt' => 'Kualitas kopi rumahan ditentukan oleh konsistensi dari panen sampai penyeduhan.',
        'content' => str_repeat('Konsistensi adalah kunci usaha kopi rumahan. ', 10),
        'cover_url' => 'https://example.com/cover.jpg',
    ]);

    $idea = Idea::query()->firstOrFail();

    $response->assertRedirect(route('ideas.show', $idea));
    expect($idea->cover)->toBe('https://example.com/cover.jpg');
});

test('an authenticated member can publish an idea', function () {
    $user = User::factory()->create(['name' => 'Sari Wulandari']);

    $response = $this->actingAs($user)->post(route('ideas.store'), [
        'title' => 'Menjaga Kualitas Kopi Rumahan',
        'topic' => 'Bisnis',
        'excerpt' => 'Kualitas kopi rumahan ditentukan oleh konsistensi dari panen sampai penyeduhan.',
        'content' => str_repeat('Konsistensi adalah kunci usaha kopi rumahan. ', 10),
        'cover' => Idea::COVER_PRESETS[0],
    ]);

    $idea = Idea::query()->firstOrFail();

    $response->assertRedirect(route('ideas.show', $idea));

    expect($idea->user_id)->toBe($user->id)
        ->and($idea->author_name)->toBe('Sari Wulandari')
        ->and($idea->author_role)->toBe('Anggota komunitas')
        ->and($idea->slug)->toBe('menjaga-kualitas-kopi-rumahan')
        ->and($idea->published_at)->not->toBeNull();
});

test('a repeated title gets a unique slug', function () {
    $user = User::factory()->create();

    $payload = [
        'title' => 'Menjaga Kualitas Kopi Rumahan',
        'topic' => 'Bisnis',
        'excerpt' => 'Kualitas kopi rumahan ditentukan oleh konsistensi dari panen sampai penyeduhan.',
        'content' => str_repeat('Konsistensi adalah kunci usaha kopi rumahan. ', 10),
        'cover' => Idea::COVER_PRESETS[0],
    ];

    $this->actingAs($user)->post(route('ideas.store'), $payload);
    $this->actingAs($user)->post(route('ideas.store'), $payload);

    expect(Idea::query()->orderBy('id')->pluck('slug')->all())
        ->toBe(['menjaga-kualitas-kopi-rumahan', 'menjaga-kualitas-kopi-rumahan-2']);
});

test('a visitor can like and unlike an idea in the same session', function () {
    $idea = Idea::factory()->create(['likes' => 4]);

    $this->from(route('ideas.show', $idea))
        ->post(route('ideas.like', $idea))
        ->assertRedirect(route('ideas.show', $idea));

    expect($idea->fresh()->likes)->toBe(5);

    $this->from(route('ideas.show', $idea))
        ->post(route('ideas.like', $idea))
        ->assertRedirect(route('ideas.show', $idea));

    expect($idea->fresh()->likes)->toBe(4);
});
