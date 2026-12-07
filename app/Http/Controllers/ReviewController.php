<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:8', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating dulu.',
            'body.required' => 'Tulis ulasan singkat.',
            'body.min' => 'Ulasan minimal 8 karakter.',
        ]);

        $review = Review::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
            ],
            $validated,
        );

        $stats = $product->reviews()->selectRaw('count(*) as count, avg(rating) as avg')->first();
        $product->forceFill([
            'reviews_count' => (int) ($stats->count ?? 0),
            'rating' => round((float) ($stats->avg ?? 0), 1),
        ])->save();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $review->wasRecentlyCreated ? 'Terima kasih! Ulasanmu sudah ditambahkan.' : 'Ulasanmu berhasil diperbarui.',
        ]);

        return back();
    }
}
