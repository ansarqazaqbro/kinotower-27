<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(Request $request, ?Film $film = null): View
    {
        $selectedFilm = $film;
        if (!$selectedFilm && $request->filled('film_id')) {
            $selectedFilm = Film::find($request->input('film_id'));
        }

        $query = Review::with([
            'film' => fn ($q) => $q->withTrashed(),
            'user' => fn ($q) => $q->withTrashed(),
        ]);

        if ($selectedFilm) {
            $query->where('film_id', $selectedFilm->id);
        } elseif ($request->filled('film_id')) {
            $query->where('film_id', (int) $request->input('film_id'));
        }

        $status = (string) $request->input('status', '');
        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'pending') {
            $query->where('is_approved', false);
        }

        $reviews = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $films = Film::orderBy('name')->get();

        return view('admin.reviews.index', compact('reviews', 'films', 'selectedFilm', 'status'));
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return redirect()
            ->back(fallback: route('admin.reviews.index'))
            ->with('success', 'Отзыв одобрен');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()
            ->back(fallback: route('admin.reviews.index'))
            ->with('success', 'Отзыв удалён');
    }
}